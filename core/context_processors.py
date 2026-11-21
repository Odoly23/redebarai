from . import content
from .forms import CaseReportForm
from .models import SiteProfile


def site_info(request):
    """Dadus ne'ebé navbar, footer, bottom bar no modal kazu presiza iha pájina hotu."""
    return {
        "rbr": {
            "founded": content.FOUNDED,
            "founded_year": content.FOUNDED_YEAR,
            "member_orgs": content.MEMBER_ORGS,
            "slogans": content.SLOGANS,
            "external_links": content.EXTERNAL_LINKS,
        },
        "site": SiteProfile.load(),
        "case_form": CaseReportForm(),
    }
