from django.conf import settings
from django.contrib import messages
from django.core.cache import cache
from django.utils.http import url_has_allowed_host_and_scheme
from django.core.mail import send_mail
from django.core.paginator import Paginator
from django.db.models import Prefetch
from django.shortcuts import get_object_or_404, redirect, render
from django.urls import reverse
from django.utils.text import slugify
from django.views.decorators.http import require_POST

from . import content
from .forms import CaseReportForm, ContactForm, NewsletterForm
from .models import (
    Activity, ActivityPhoto, Document, HeroSlide, Member, NewsletterSubscriber, NewsPost, Partner,
    SiteProfile,
)


def _activities():
    return Activity.objects.filter(is_published=True).prefetch_related(
        Prefetch("photos", queryset=ActivityPhoto.objects.order_by("order", "id"))
    )


def _rate_ok(request, key, limit=3, seconds=3600):
    """Limita formuláriu públiku: `limit` envia kada `seconds` husi IP ida."""
    ip = request.META.get("HTTP_X_FORWARDED_FOR", request.META.get("REMOTE_ADDR", "")).split(",")[0].strip()
    ck = f"rbr-rate:{key}:{ip}"
    n = cache.get(ck, 0)
    if n >= limit:
        return False
    cache.set(ck, n + 1, seconds)
    return True


def _safe_next(request, default):
    nxt = request.POST.get("next", "")
    if nxt and url_has_allowed_host_and_scheme(nxt, allowed_hosts={request.get_host()},
                                               require_https=request.is_secure()):
        return nxt
    return default


def _news_feed(limit=5):
    """Atividade + Notísia kahur, foun liu uluk. Kartaun dahuluk (boot) presiza foto."""
    items = []
    for a in _activities()[:limit]:
        photos = list(a.photos.all())
        items.append({
            "title": a.title, "url": a.get_absolute_url(), "date": a.date,
            "place": ", ".join(x for x in (a.suku, a.municipality) if x),
            "excerpt": a.findings, "image": photos[0].image.url if photos else "",
            "cat": a.category, "cat_label": a.get_category_display(),
        })
    for n in NewsPost.objects.filter(is_published=True)[:limit]:
        items.append({
            "title": n.title, "url": n.get_absolute_url(), "date": n.published_on,
            "place": n.municipality, "excerpt": n.excerpt, "image": n.image_src,
            "cat": slugify(n.category or "Notísia") or "notisia", "cat_label": n.category or "Notísia",
        })
    items.sort(key=lambda x: x["date"], reverse=True)
    items = items[:limit]
    for i, it in enumerate(items):
        if it["image"]:
            if i:
                items.insert(0, items.pop(i))
            break
    return items


def _home_context():
    members = list(Member.objects.filter(is_active=True))
    member_list = members or content.known_members()
    site = SiteProfile.load()
    activities = list(_activities()[:12])
    # Foto asli de'it (la iha SVG/ilustrasaun): foto atividade → foto notísia.
    photos = []
    for a in activities:
        ph = list(a.photos.all())
        if ph:
            photos.append({"src": ph[0].image.url, "caption": ph[0].caption or a.title, "url": a.get_absolute_url()})
    for n in NewsPost.objects.filter(is_published=True).exclude(image="", image_url="")[:15]:
        if n.image_src:
            photos.append({"src": n.image_src, "caption": n.title, "url": n.get_absolute_url()})

    def pick(i):
        return photos[i]["src"] if i < len(photos) else ""

    # Slider hero: Slide hero (admin) → foto hero perfil → foto atividade/notísia. Maks. 5.
    slides = [{"src": s.image.url, "caption": s.title, "credit": s.image_credit, "url": s.button_url}
              for s in HeroSlide.objects.filter(is_active=True) if s.image]
    if site.hero_image:
        slides.append({"src": site.hero_image.url, "caption": "", "credit": "", "url": ""})
    seen = {x["src"] for x in slides}
    for p in photos:
        if len(slides) >= 5:
            break
        if p["src"] not in seen:
            slides.append({**p, "credit": ""})
            seen.add(p["src"])
    slides = slides[:5]

    used_focus = {f for m in member_list for f in (m["focus"] if isinstance(m, dict) else m.focus)}
    partners = Partner.objects.filter(is_active=True)
    partner_groups = [
        (key, label, [p for p in partners if p.kind == kind])
        for key, label, kind in (("donors", "Doadór", Partner.Kind.DOADOR),
                                 ("partners", "Parseiru", Partner.Kind.PARSEIRU),
                                 ("networks", "Rede", Partner.Kind.REDE))
    ]
    feed = _news_feed()
    impact = site.impact_activity if site.impact_activity_id and site.impact_activity.is_published else None
    if impact is None:
        impact = next((a for a in activities if "ilimanu" in a.title.lower()), None) or next(
            (a for a in activities if list(a.photos.all())), None)

    return {
        "hero_slides": slides,
        "about_image": site.about_image.url if site.about_image else pick(1),
        "stats": content.STATS,
        "values": content.VALUES,
        "programs": content.PROGRAMS,
        "program_areas": [{**a, "image": pick(i + 2)}
                          for i, a in enumerate(content.PROGRAM_AREAS)],
        "membership": content.MEMBERSHIP,
        "tau_matan_duties": content.TAU_MATAN_DUTIES,
        "members": member_list,
        "members_real": bool(members),
        "member_municipalities": sorted({m.municipality for m in members if m.municipality}),
        "focus_filters": [(k, v) for k, v in content.FOCUS_LABELS.items() if k in used_focus],
        "focus_labels": content.FOCUS_LABELS,
        "news_feed": feed,
        "news_categories": sorted({(i["cat"], i["cat_label"]) for i in feed}, key=lambda x: x[1]),
        "documents": Document.objects.filter(is_published=True).order_by("-id")[:5],  # foun liu iha website
        "document_categories": Document.Category.choices,
        "land_law": content.LAND_LAW,
        "secretariat": content.SECRETARIAT,
        "partner_groups": partner_groups,
        "partner_logos": list(partners),
        "partner_fallback": content.MEMBER_ORGS_KNOWN,
        "impact": impact,
        "impact_photo": (list(impact.photos.all())[0].image.url if impact and list(impact.photos.all()) else ""),
        "contact_form": ContactForm(),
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


@require_POST
def newsletter(request):
    form = NewsletterForm(request.POST)
    back = _safe_next(request, reverse("core:home") + "#kontaktu")
    if not _rate_ok(request, "news"):
        messages.error(request, "Ita haruka ona dala barak. Favór koko fali oras ida tan.")
    elif form.is_valid():
        NewsletterSubscriber.objects.update_or_create(
            email=form.cleaned_data["email"].lower(), defaults={"is_active": True})
        messages.success(request, "Obrigadu! Ita subskreve ona ba newsletter Rede ba Rai.")
    else:
        messages.error(request, "Email la loos. Favór hakerek fali.")
    return redirect(back)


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
        if not _rate_ok(request, "contact"):
            messages.error(request, "Ita haruka ona mensajen barak. Favór koko fali oras ida tan.")
            return redirect(_safe_next(request, reverse("core:contact")))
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
            return redirect(_safe_next(request, reverse("core:contact") + "#formulariu"))
        status = 400
    else:
        form, status = ContactForm(), 200
    return render(request, "pages/contact.html", {
        "form": form,
        "secretariat": content.SECRETARIAT,
    }, status=status)
