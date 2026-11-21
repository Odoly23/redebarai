from django.contrib import admin

from .models import (
    Activity, ActivityPhoto, CaseReport, ContactMessage, Document, HeroSlide, Member, NewsPost,
    Partner, SiteProfile,
)

admin.site.site_header = "Rede ba Rai — Administrasaun website"
admin.site.site_title = "Rede ba Rai"


@admin.register(SiteProfile)
class SiteProfileAdmin(admin.ModelAdmin):
    fieldsets = (
        ("Lokasi", {"fields": ("address", "latitude", "longitude", "office_hours"),
                    "description": "Atu hetan koordenada: loke openstreetmap.org, klik-loos iha fatin → 'Show address'."}),
        ("Kontaktu & WhatsApp", {"fields": ("phone", "email", "whatsapp_1", "whatsapp_2")}),
        ("Média sosiál", {"fields": ("facebook_url", "youtube_url", "instagram_url")}),
    )

    def has_add_permission(self, request):
        return not SiteProfile.objects.exists()

    def has_delete_permission(self, request, obj=None):
        return False


@admin.register(HeroSlide)
class HeroSlideAdmin(admin.ModelAdmin):
    list_display = ("title", "order", "is_active")
    list_editable = ("order", "is_active")


class ActivityPhotoInline(admin.TabularInline):
    model = ActivityPhoto
    extra = 5
    max_num = 12


@admin.register(Activity)
class ActivityAdmin(admin.ModelAdmin):
    list_display = ("title", "category", "municipality", "suku", "date", "photo_count", "is_published")
    list_filter = ("category", "municipality", "is_published")
    search_fields = ("title", "suku", "implementers", "findings")
    prepopulated_fields = {"slug": ("title",)}
    date_hierarchy = "date"
    inlines = [ActivityPhotoInline]

    @admin.display(description="Foto")
    def photo_count(self, obj):
        return obj.photos.count()


@admin.register(Member)
class MemberAdmin(admin.ModelAdmin):
    list_display = ("name", "acronym", "kind", "municipality", "focus_kazu", "focus_legal", "focus_edukasaun", "is_active")
    list_filter = ("kind", "municipality", "focus_kazu", "focus_legal", "focus_edukasaun")
    list_editable = ("focus_kazu", "focus_legal", "focus_edukasaun", "is_active")
    search_fields = ("name", "acronym")


@admin.register(Partner)
class PartnerAdmin(admin.ModelAdmin):
    list_display = ("name", "kind", "since_year", "order", "is_active")
    list_filter = ("kind", "is_active")
    list_editable = ("order", "is_active")
    search_fields = ("name",)


@admin.register(Document)
class DocumentAdmin(admin.ModelAdmin):
    list_display = ("title", "category", "language", "published_on", "is_published")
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
    list_display = ("case_type", "municipality", "suku", "phone", "created_at", "handled")
    list_filter = ("case_type", "municipality", "handled")
    list_editable = ("handled",)
    readonly_fields = ("name", "phone", "municipality", "suku", "case_type", "description", "created_at")


@admin.register(ContactMessage)
class ContactMessageAdmin(admin.ModelAdmin):
    list_display = ("subject", "name", "contact", "created_at", "answered")
    list_filter = ("answered",)
    list_editable = ("answered",)
    readonly_fields = ("name", "contact", "organization", "subject", "message", "created_at")
