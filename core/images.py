"""
Imajen responsivu: foto iha media/ → versaun WebP ki'ik (480/960/1600 px) iha media/_r/.
Kria dala ida (bainhira uluk presiza), depois serve husi fail. Foto husi li'ur (URL) la muda.
"""

import logging
from pathlib import Path

from django.conf import settings

log = logging.getLogger(__name__)
WIDTHS = (480, 720, 960, 1600)


def _media_prefix():
    return "/" + settings.MEDIA_URL.strip("/") + "/"


def local_path(url):
    """URL /media/... → (dalan fail, dalan relativu) ka None."""
    prefix = _media_prefix()
    if not url or not url.startswith(prefix):
        return None
    rel = url[len(prefix):].split("?")[0]
    root = Path(settings.MEDIA_ROOT).resolve()
    path = (root / rel).resolve()
    if root not in path.parents or not path.is_file():
        return None
    return path, rel


def resized(url, width):
    """Fila URL WebP ho luan maks. `width`; se la bele, fila URL orijinál."""
    found = local_path(url)
    if not found:
        return url
    src, rel = found
    if rel.startswith("_r/"):
        return url
    dest = Path(settings.MEDIA_ROOT) / "_r" / str(width) / (rel + ".webp")
    try:
        if not dest.exists() or dest.stat().st_mtime < src.stat().st_mtime:
            from PIL import Image, ImageOps

            with Image.open(src) as im:
                im = ImageOps.exif_transpose(im)
                if im.width > width:
                    im = im.resize((width, round(im.height * width / im.width)), Image.LANCZOS)
                if im.mode not in ("RGB", "RGBA"):
                    im = im.convert("RGBA" if "transparency" in im.info else "RGB")
                dest.parent.mkdir(parents=True, exist_ok=True)
                im.save(dest, "WEBP", quality=72, method=5)
        return _media_prefix() + "_r/" + str(width) + "/" + rel + ".webp"
    except Exception:  # fail korruptu ka formatu la suporta → uza orijinál
        log.warning("La konsege kria imajen ki'ik ba %s", url, exc_info=True)
        return url


def srcset(url, widths=WIDTHS):
    if not local_path(url):
        return ""
    return ", ".join(f"{resized(url, w)} {w}w" for w in widths)
