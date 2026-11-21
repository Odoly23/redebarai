from django.conf import settings
from django.contrib import messages
from django.core.mail import send_mail
from django.core.paginator import Paginator
from django.db.models import Prefetch
from django.shortcuts import get_object_or_404, redirect, render
from django.urls import reverse
from django.views.decorators.http import require_POST

from . import content
from .forms import CaseReportForm, ContactForm
from .models import Activity, ActivityPhoto, Document, HeroSlide, Member, NewsPost, Partner


def _activities():
    return Activity.objects.filter(is_published=True).prefetch_related(
        Prefetch("photos", queryset=ActivityPhoto.objects.order_by("order", "id"))
    )


def _home_context():
    members = list(Member.objects.filter(is_active=True))
    return {
        "slides": HeroSlide.objects.filter(is_active=True),
        "fallback_slides": content.FALLBACK_SLIDES,
        "stats": content.STATS,
        "values": content.VALUES,
        "programs": content.PROGRAMS,
        "membership": content.MEMBERSHIP,
        "tau_matan_duties": content.TAU_MATAN_DUTIES,
        "members": members,
        "fallback_members": [] if members else content.known_members(),
        "member_municipalities": sorted({m.municipality for m in members if m.municipality}),
        "municipalities": content.MUNICIPALITIES,
        "activities": _activities()[:3],
        "fallback_activities": content.FALLBACK_ACTIVITIES,
        "documents": Document.objects.filter(is_published=True)[:6],
        "fallback_documents": content.FALLBACK_DOCUMENTS,
        "document_categories": Document.Category.choices,
        "land_law": content.LAND_LAW,
        "secretariat": content.SECRETARIAT,
        "partners": Partner.objects.filter(is_active=True)[:12],
        "news_list": NewsPost.objects.filter(is_published=True)[:3],
    }


def home(request):
    return render(request, "home.html", _home_context())


@require_POST
def case_report(request):
    """Simu pengaduan husi modal 'Hato'o Kazu'. Funsiona mós sein JavaScript."""
    form = CaseReportForm(request.POST)
    if form.is_valid():
        report = form.save()
        send_mail(
            subject=f"[Rede ba Rai] Kazu foun: {report}",
            message=(
                f"Naran: {report.name or '-'}\nTelefone: {report.phone}\n"
                f"Munisípiu: {report.municipality} / {report.suku or '-'}\n"
                f"Tipu: {report.get_case_type_display()}\n\n{report.description}"
            ),
            from_email=settings.DEFAULT_FROM_EMAIL,
            recipient_list=[settings.RBR_CASE_EMAIL],
            fail_silently=True,
        )
        messages.success(
            request,
            "Ami simu ona ita-nia kazu. Ekipa Kazu sei kontaktu ita iha loron servisu tolu nia laran.",
        )
        return redirect(reverse("core:home") + "#sekretariadu")

    messages.error(request, "Kazu seidauk haruka. Favór hadi'a kampu ne'ebé marka ho mean.")
    context = {**_home_context(), "case_form": form, "open_case_modal": True}
    return render(request, "home.html", context, status=400)


def activities(request):
    qs = _activities()
    current = request.GET.get("kategoria", "")
    if current in dict(Activity.Category.choices):
        qs = qs.filter(category=current)
    else:
        current = ""
    page = Paginator(qs, 8).get_page(request.GET.get("pajina"))
    return render(request, "pages/activities.html", {
        "page_obj": page,
        "categories": Activity.Category.choices,
        "current": current,
        "fallback_activities": content.FALLBACK_ACTIVITIES if not Activity.objects.exists() else [],
    })


def activity(request, slug):
    obj = get_object_or_404(_activities(), slug=slug)
    return render(request, "pages/activity_detail.html", {
        "activity": obj,
        "more": _activities().exclude(pk=obj.pk)[:2],
    })


def documents(request):
    qs = Document.objects.filter(is_published=True)
    current = request.GET.get("kategoria", "")
    if current in dict(Document.Category.choices):
        qs = qs.filter(category=current)
    else:
        current = ""
    page = Paginator(qs, 15).get_page(request.GET.get("pajina"))
    return render(request, "pages/documents.html", {
        "page_obj": page,
        "categories": Document.Category.choices,
        "current": current,
        "land_law": content.LAND_LAW,
    })


def partners(request):
    qs = Partner.objects.filter(is_active=True)
    return render(request, "pages/partners.html", {
        "donors": qs.filter(kind=Partner.Kind.DOADOR),
        "partner_orgs": qs.filter(kind=Partner.Kind.PARSEIRU),
        "networks": qs.filter(kind=Partner.Kind.REDE),
        "member_orgs_known": content.MEMBER_ORGS_KNOWN,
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
