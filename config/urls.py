from django.conf import settings
from django.conf.urls.static import static
from django.contrib import admin
from django.contrib.sitemaps.views import sitemap
from django.http import HttpResponse
from django.urls import include, path

from core.sitemaps import SITEMAPS


def robots_txt(request):
    # Dalan admin la hakerek iha ne'e (labele fó-hatene ba bot).
    lines = ["User-agent: *", "Allow: /", "Disallow: /i18n/", "Disallow: /newsletter/", "Disallow: /hato-o-kazu/",
             f"Sitemap: {request.scheme}://{request.get_host()}/sitemap.xml"]
    return HttpResponse("\n".join(lines) + "\n", content_type="text/plain")


urlpatterns = [
    path(settings.ADMIN_URL, admin.site.urls),
    path("robots.txt", robots_txt),
    path("sitemap.xml", sitemap, {"sitemaps": SITEMAPS}, name="django.contrib.sitemaps.views.sitemap"),
    path("i18n/", include("django.conf.urls.i18n")),  # set_language view
    path("", include("core.urls")),
]

if settings.DEBUG:
    urlpatterns += static(settings.MEDIA_URL, document_root=settings.MEDIA_ROOT)
elif settings.SERVE_MEDIA:
    # Hosting ne'ebé la serve /media/ rasik (ezemplu cPanel/Passenger): Django serve ho cache naruk.
    from django.urls import re_path
    from django.views.decorators.cache import cache_control
    from django.views.static import serve

    urlpatterns += [re_path(r"^%s(?P<path>.*)$" % settings.MEDIA_URL.lstrip("/"),
                            cache_control(public=True, max_age=60 * 60 * 24 * 30)(serve),
                            {"document_root": settings.MEDIA_ROOT})]
