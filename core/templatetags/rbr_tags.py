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
