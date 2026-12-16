"""Filtru template Rede ba Rai."""

import nh3
from django import template
from django.template.defaultfilters import linebreaks
from django.utils.safestring import mark_safe

register = template.Library()

# Tag HTML ne'ebé permite iha konteúdu notísia (husi admin ka husi WordPress uluk).
ALLOWED_TAGS = {
    "p", "br", "a", "img", "figure", "figcaption", "h2", "h3", "h4", "h5", "ul", "ol", "li",
    "strong", "b", "em", "i", "u", "blockquote", "sup", "sub", "table", "thead", "tbody", "tr",
    "th", "td", "hr", "span",
}
ALLOWED_ATTRS = {
    "a": {"href", "title", "id", "name"},
    "img": {"src", "alt", "width", "height", "loading"},
    "td": {"colspan", "rowspan"},
    "th": {"colspan", "rowspan"},
    "sup": {"id"},
    "p": {"id"},
}


def clean_html(value):
    """Hamoos HTML: hasai script, style, iframe, atributu style/on* no link javascript:."""
    return nh3.clean(
        value or "",
        tags=ALLOWED_TAGS,
        attributes=ALLOWED_ATTRS,
        url_schemes={"http", "https", "mailto", "tel"},
        link_rel="noopener noreferrer",
    )


@register.filter
def richtext(value):
    """Testu simples → parágrafu; HTML → HTML hamoos ona (seguru atu hatudu)."""
    if not value:
        return ""
    if "<" in value and ">" in value:
        return mark_safe(clean_html(value))
    return linebreaks(value)


@register.filter
def img_w(url, width):
    """{{ url|img_w:960 }} → WebP luan 960 px (foto lokál) ka URL orijinál."""
    from core.images import resized

    return resized(url, int(width))


@register.filter
def img_srcset(url, widths="480,720,960,1600"):
    """{{ url|img_srcset }} → 'a.webp 480w, b.webp 960w, …' (mamuk ba foto husi li'ur)."""
    from core.images import srcset

    return srcset(url, tuple(int(w) for w in str(widths).split(",")))


_CSS_CACHE = {}


@register.simple_tag(takes_context=True)
def inline_css(context, path):
    """
    CSS kritiku inline (la iha pedidu HTTP ekstra → FCP lalais). Uza nonce CSP.
    url("../x") troka ba URL static absolutu (ho hash manifest iha produsaun).
    """
    import re as _re

    from django.contrib.staticfiles import finders
    from django.contrib.staticfiles.storage import staticfiles_storage
    from django.templatetags.static import static
    from django.utils.html import format_html

    manifest = hasattr(staticfiles_storage, "stored_name")
    css = _CSS_CACHE.get(path) if manifest else None
    if css is None:
        if not manifest:
            src = finders.find(path)
            with open(src, encoding="utf-8") as fh:
                css = fh.read()
        else:
            try:
                with staticfiles_storage.open(staticfiles_storage.stored_name(path)) as fh:
                    css = fh.read().decode("utf-8")
            except (ValueError, FileNotFoundError):  # seidauk collectstatic → uza fail fonte
                manifest = False
                with open(finders.find(path), encoding="utf-8") as fh:
                    css = fh.read()
        base = static(path).rsplit("/", 1)[0] + "/"

        def fix(m):
            url = m.group(2)
            if url.startswith(("data:", "http:", "https:", "/")):
                return m.group(0)
            if manifest:  # manifest: hash ona iha laran (../fonts/x.hash.woff2)
                parts = (base + url).split("/")
                out = []
                for p_ in parts:
                    if p_ == "..":
                        out.pop()
                    elif p_ != ".":
                        out.append(p_)
                return f'url({m.group(1)}{"/".join(out)}{m.group(1)})'
            rel = (path.rsplit("/", 1)[0] + "/" + url).split("/")
            out = []
            for p_ in rel:
                if p_ == "..":
                    out.pop()
                elif p_ != ".":
                    out.append(p_)
            return f'url({m.group(1)}{static("/".join(out))}{m.group(1)})'

        css = _re.sub(r"url\((['\"]?)([^'\")]+)\1\)", fix, css)
        if manifest:
            _CSS_CACHE[path] = css
    nonce = context.get("csp_nonce", "")
    return format_html('<style nonce="{}">{}</style>', nonce, mark_safe(css))


@register.simple_tag(takes_context=True)
def jsonld(context, data):
    """<script type="application/ld+json"> seguru (escape <, >, &) ho nonce CSP."""
    import json

    from django.utils.html import format_html
    from django.utils.safestring import mark_safe as _safe

    raw = json.dumps(data, ensure_ascii=False).replace("<", "\\u003c").replace(">", "\\u003e").replace("&", "\\u0026")
    return format_html('<script type="application/ld+json" nonce="{}">{}</script>', context.get("csp_nonce", ""), _safe(raw))
