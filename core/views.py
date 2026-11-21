from django.conf import settings
from django.contrib import messages
from django.core.mail import send_mail
from django.shortcuts import redirect, render
from django.urls import reverse
from django.views.decorators.http import require_POST

from . import content
from .forms import CaseReportForm
from .models import Document, NewsPost


def _home_context():
    return {
        "slogans": content.SLOGANS,
        "values": content.VALUES,
        "programs": content.PROGRAMS,
        "membership": content.MEMBERSHIP,
        "tau_matan_duties": content.TAU_MATAN_DUTIES,
        "secretariat": content.SECRETARIAT,
        "member_orgs_known": content.MEMBER_ORGS_KNOWN,
        "municipalities": content.MUNICIPALITIES,
        "document_categories": Document.Category.choices,
        "documents": Document.objects.filter(is_published=True)[:6],
        "news_list": NewsPost.objects.filter(is_published=True)[:3],
    }


def home(request):
    return render(request, "home.html", _home_context())


@require_POST
def case_report(request):
    """Simu kazu husi modal 'Hato'o Kazu'. Funsiona mós sein JavaScript."""
    form = CaseReportForm(request.POST)
    if form.is_valid():
        report = form.save()
        send_mail(
            subject=f"[Rede ba Rai] Kazu foun: {report}",
            message=(
                f"Naran: {report.name or '-'}\nTelefone: {report.phone}\n"
                f"Munisípiu: {report.municipality}\nTipu: {report.get_case_type_display()}\n\n"
                f"{report.description}"
            ),
            from_email=settings.DEFAULT_FROM_EMAIL,
            recipient_list=[settings.RBR_CASE_EMAIL],
            fail_silently=True,
        )
        messages.success(
            request,
            "Ami simu ona ita-nia kazu. Ekipa Kazu sei telefone ita iha loron servisu tolu nia laran.",
        )
        return redirect(reverse("core:home") + "#sekretariadu")

    messages.error(request, "Kazu seidauk haruka. Favór hadi'a kampu ne'ebé marka ho mean.")
    context = {**_home_context(), "case_form": form, "open_case_modal": True}
    return render(request, "home.html", context, status=400)
