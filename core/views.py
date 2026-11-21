from django.conf import settings
from django.contrib import messages
from django.core.mail import send_mail
from django.core.paginator import Paginator
from django.shortcuts import get_object_or_404, redirect, render
from django.urls import reverse

from . import content
from .forms import ContactForm
from .models import Document, GalleryAlbum, HeroSlide, NewsPost, Partner


def home(request):
    return render(request, "home.html", {
        "slides": HeroSlide.objects.filter(is_active=True),
        "fallback_slides": content.FALLBACK_SLIDES,
        "programs": content.PROGRAMS,
        "albums": GalleryAlbum.objects.filter(is_published=True)[:4],
        "fallback_albums": content.FALLBACK_ALBUMS,
        "news_list": NewsPost.objects.filter(is_published=True)[:3],
        "documents": Document.objects.filter(is_published=True)[:4],
        "partners": Partner.objects.filter(is_active=True),
        "member_orgs_known": content.MEMBER_ORGS_KNOWN,
    })


def about(request):
    return render(request, "pages/about.html", {
        "values": content.VALUES,
        "membership": content.MEMBERSHIP,
        "tau_matan_duties": content.TAU_MATAN_DUTIES,
        "secretariat": content.SECRETARIAT,
        "member_orgs_known": content.MEMBER_ORGS_KNOWN,
        "municipalities": content.MUNICIPALITIES,
        "programs": content.PROGRAMS,
    })


def partners(request):
    qs = Partner.objects.filter(is_active=True)
    return render(request, "pages/partners.html", {
        "donors": qs.filter(kind=Partner.Kind.DOADOR),
        "partner_orgs": qs.filter(kind=Partner.Kind.PARSEIRU),
        "networks": qs.filter(kind=Partner.Kind.REDE),
        "member_orgs_known": content.MEMBER_ORGS_KNOWN,
    })


def _category_filter(request, qs, choices):
    current = request.GET.get("kategoria", "")
    if current in dict(choices):
        qs = qs.filter(category=current)
    else:
        current = ""
    return qs, current


def gallery(request):
    qs, current = _category_filter(
        request, GalleryAlbum.objects.filter(is_published=True), GalleryAlbum.Category.choices
    )
    page = Paginator(qs, 12).get_page(request.GET.get("pajina"))
    return render(request, "pages/gallery.html", {
        "page_obj": page,
        "categories": GalleryAlbum.Category.choices,
        "current": current,
        "fallback_albums": content.FALLBACK_ALBUMS if not GalleryAlbum.objects.exists() else [],
    })


def album(request, slug):
    album = get_object_or_404(GalleryAlbum, slug=slug, is_published=True)
    return render(request, "pages/album.html", {
        "album": album,
        "photos": album.photos.all(),
        "related": GalleryAlbum.objects.filter(is_published=True).exclude(pk=album.pk)[:3],
    })


def documents(request):
    qs, current = _category_filter(
        request, Document.objects.filter(is_published=True), Document.Category.choices
    )
    page = Paginator(qs, 15).get_page(request.GET.get("pajina"))
    return render(request, "pages/documents.html", {
        "page_obj": page,
        "categories": Document.Category.choices,
        "current": current,
    })


def news_list(request):
    page = Paginator(NewsPost.objects.filter(is_published=True), 9).get_page(request.GET.get("pajina"))
    return render(request, "pages/news_list.html", {"page_obj": page})


def news_detail(request, slug):
    post = get_object_or_404(NewsPost, slug=slug, is_published=True)
    return render(request, "pages/news_detail.html", {
        "post": post,
        "more": NewsPost.objects.filter(is_published=True).exclude(pk=post.pk)[:3],
    })


def contact(request):
    if request.method == "POST":
        form = ContactForm(request.POST)
        if form.is_valid():
            msg = form.save()
            send_mail(
                subject=f"[Website RbR] {msg.subject}",
                message=f"{msg.name} ({msg.contact}) {msg.organization}\n\n{msg.message}",
                from_email=settings.DEFAULT_FROM_EMAIL,
                recipient_list=[settings.RBR_CONTACT_EMAIL],
                fail_silently=True,
            )
            messages.success(request, "Obrigadu! Sekretariadu simu ona ita-nia mensajen no sei responde lalais.")
            return redirect(reverse("core:contact") + "#formulariu")
        status = 400
    else:
        form, status = ContactForm(), 200
    return render(request, "pages/contact.html", {
        "form": form,
        "secretariat": content.SECRETARIAT,
    }, status=status)
