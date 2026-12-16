from django.contrib.sitemaps import Sitemap
from django.urls import reverse

from .models import Activity, NewsPost


class StaticSitemap(Sitemap):
    changefreq = "weekly"

    def items(self):
        return ["core:home", "core:activities", "core:news", "core:documents", "core:partners", "core:contact"]

    def location(self, item):
        return reverse(item)


class NewsSitemap(Sitemap):
    changefreq = "monthly"

    def items(self):
        return NewsPost.objects.filter(is_published=True)

    def lastmod(self, obj):
        return obj.published_on


class ActivitySitemap(Sitemap):
    changefreq = "monthly"

    def items(self):
        return Activity.objects.filter(is_published=True)

    def lastmod(self, obj):
        return obj.date


SITEMAPS = {"pages": StaticSitemap, "news": NewsSitemap, "activities": ActivitySitemap}
