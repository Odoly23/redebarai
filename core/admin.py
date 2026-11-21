from django.contrib import admin

from .models import (
    ContactMessage, Document, GalleryAlbum, GalleryPhoto, HeroSlide, NewsPost, Partner, SiteProfile,
)

admin.site.site_header = "Rede ba Rai — Administrasaun website"
admin.site.site_title = "Rede ba Rai"


@admin.register(SiteProfile)
class SiteProfileAdmin(admin.ModelAdmin):
    fieldsets = (
        ("Lokasi", {"fields": ("address", "latitude", "longitude", "office_hours"),
                    "description": "Atu hetan koordenada: loke openstreetmap.org, klik-loos iha fatin → 'Show address'."}),
        ("Kontaktu", {"fields": ("phone", "email", "facebook_url")}),
    )

    def has_add_permission(self, request):
        return not SiteProfile.objects.exists()

    def has_delete_permission(self, request, obj=None):
        return False


@admin.register(HeroSlide)
class HeroSlideAdmin(admin.ModelAdmin):
    list_display = ("title", "order", "is_active")
    list_editable = ("order", "is_active")


@admin.register(Partner)
class PartnerAdmin(admin.ModelAdmin):
    list_display = ("name", "kind", "since_year", "order", "is_active")
    list_filter = ("kind", "is_active")
    list_editable = ("order", "is_active")
    search_fields = ("name",)


class GalleryPhotoInline(admin.TabularInline):
    model = GalleryPhoto
    extra = 3


@admin.register(GalleryAlbum)
class GalleryAlbumAdmin(admin.ModelAdmin):
    list_display = ("title", "category", "municipality", "date", "is_published")
    list_filter = ("category", "municipality", "is_published")
    prepopulated_fields = {"slug": ("title",)}
    inlines = [GalleryPhotoInline]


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


@admin.register(ContactMessage)
class ContactMessageAdmin(admin.ModelAdmin):
    list_display = ("subject", "name", "contact", "created_at", "answered")
    list_filter = ("answered",)
    list_editable = ("answered",)
    readonly_fields = ("name", "contact", "organization", "subject", "message", "created_at")
