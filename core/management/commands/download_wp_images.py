"""
Download foto asli husi redebarai.org/wp-content/uploads ba media/wp/ no troka link iha Notísia.

Uza (iha servidór ne'ebé iha internet), depois `import_wordpress`:
    python manage.py download_wp_images            # download + troka link
    python manage.py download_wp_images --dry-run  # haree lista de'it

Seguransa (website uluk hetan hack):
    * Download de'it husi redebarai.org/wp-content/uploads/ (la tuir redirect ba host seluk).
    * Kada fail tenke imajen loos (Pillow verify: JPEG/PNG/GIF/WEBP), maks. 10 MB.
      Fail PHP/HTML ne'ebé subar ho naran .jpg la rai.
    * Naran fail hamoos; la bele sai husi folder media/wp/.
"""

import io
import re
import urllib.request
from pathlib import Path, PurePosixPath
from urllib.parse import unquote, urlparse

from django.conf import settings
from django.core.management.base import BaseCommand

from core.models import NewsPost

ALLOWED_HOSTS = {"redebarai.org", "www.redebarai.org"}
URL_RE = re.compile(r"https?://(?:www\.)?redebarai\.org/wp-content/uploads/[^\"'\s<>?#]+", re.I)
MAX_BYTES = 10 * 1024 * 1024
OK_FORMATS = {"JPEG", "PNG", "GIF", "WEBP"}


class _NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        if urlparse(newurl).hostname in ALLOWED_HOSTS and "/wp-content/uploads/" in newurl:
            return super().redirect_request(req, fp, code, msg, headers, newurl)
        return None


def safe_relpath(url):
    """Dalan relativu husi URL uploads → PurePosixPath seguru (la iha '..')."""
    path = unquote(urlparse(url).path).split("/wp-content/uploads/", 1)[1]
    parts = [re.sub(r"[^\w.\-]", "_", p) for p in PurePosixPath(path).parts if p not in ("", ".", "..")]
    return PurePosixPath(*parts) if parts else None


def verify_image(data):
    from PIL import Image

    with Image.open(io.BytesIO(data)) as im:
        fmt = im.format
        im.verify()
    return fmt in OK_FORMATS


class Command(BaseCommand):
    help = "Download foto asli husi redebarai.org ba media/wp/ no troka link iha Notísia."

    def add_arguments(self, parser):
        parser.add_argument("--dry-run", action="store_true")
        parser.add_argument("--timeout", type=int, default=30)

    def handle(self, *args, **opts):
        opener = urllib.request.build_opener(_NoRedirect)
        opener.addheaders = [("User-Agent", "RedeBaRai-migration/1.0")]
        media_root = Path(settings.MEDIA_ROOT).resolve()
        media_url = "/" + settings.MEDIA_URL.strip("/") + "/"
        done, failed, rejected = {}, [], []

        def fetch(url):
            if url in done:
                return done[url]
            rel = safe_relpath(url)
            if rel is None or urlparse(url).hostname not in ALLOWED_HOSTS:
                return None
            dest = (media_root / "wp" / rel).resolve()
            if media_root not in dest.parents:
                return None
            local = media_url + "wp/" + str(rel)
            if dest.exists():
                done[url] = local
                return local
            if opts["dry_run"]:
                self.stdout.write(f"  download: {url}")
                return None
            try:
                with opener.open(url, timeout=opts["timeout"]) as resp:
                    data = resp.read(MAX_BYTES + 1)
            except Exception as exc:  # rede, 404, timeout
                failed.append(f"{url} ({exc})")
                done[url] = None
                return None
            try:
                ok = len(data) <= MAX_BYTES and verify_image(data)
            except Exception:
                ok = False
            if not ok:
                rejected.append(url)
                done[url] = None
                return None
            dest.parent.mkdir(parents=True, exist_ok=True)
            dest.write_bytes(data)
            dest.chmod(0o644)
            done[url] = local
            return local

        changed = 0
        for post in NewsPost.objects.all():
            body = post.body or ""
            new_body = URL_RE.sub(lambda m: fetch(m.group(0)) or m.group(0), body)
            updates = {}
            if new_body != body:
                updates["body"] = new_body
            if post.image_url and URL_RE.fullmatch(post.image_url):
                local = fetch(post.image_url)
                if local:
                    updates["image"] = local[len(media_url):]
                    updates["image_url"] = ""
            if updates and not opts["dry_run"]:
                NewsPost.objects.filter(pk=post.pk).update(**updates)
                changed += 1

        ok_count = sum(1 for v in done.values() if v)
        self.stdout.write(self.style.SUCCESS(
            f"Foto rai ona: {ok_count} · notísia atualiza: {changed} · falla download: {len(failed)} · "
            f"rejeita (la'ós imajen): {len(rejected)}" + (" (DRY RUN)" if opts["dry_run"] else "")))
        for line in failed[:20]:
            self.stdout.write(self.style.WARNING(f"  falla: {line}"))
        for url in rejected:
            self.stdout.write(self.style.ERROR(f"  rejeita: {url}"))
