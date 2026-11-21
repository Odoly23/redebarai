from django.contrib import admin

from .models import CaseReport, Document, NewsPost


@admin.register(Document)
class DocumentAdmin(admin.ModelAdmin):
    list_display = ("title", "category", "published_on", "is_published")
    list_filter = ("category", "is_published")
    search_fields = ("title", "summary")


@admin.register(NewsPost)
class NewsPostAdmin(admin.ModelAdmin):
    list_display = ("title", "municipality", "published_on", "is_published")
    list_filter = ("is_published", "municipality")
    prepopulated_fields = {"slug": ("title",)}
    search_fields = ("title", "excerpt")


@admin.register(CaseReport)
class CaseReportAdmin(admin.ModelAdmin):
    list_display = ("case_type", "municipality", "phone", "created_at", "handled")
    list_filter = ("case_type", "municipality", "handled")
    list_editable = ("handled",)
