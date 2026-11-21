from . import content
from .forms import CaseReportForm


def site_info(request):
    """Dadus ne'ebé navbar, footer no modal kazu presiza iha pájina hotu."""
    coordinator = content.SECRETARIAT[0]
    return {
        "rbr": {
            "founded": content.FOUNDED,
            "founded_year": content.FOUNDED_YEAR,
            "member_orgs": content.MEMBER_ORGS,
            "slogans": content.SLOGANS,
            "external_links": content.EXTERNAL_LINKS,
            "contact_phone": coordinator["phone"],
            "contact_email": coordinator["email"],
            "case_phone": content.SECRETARIAT[2]["phone"],
            "case_email": content.SECRETARIAT[2]["email"],
        },
        "case_form": CaseReportForm(),
    }
