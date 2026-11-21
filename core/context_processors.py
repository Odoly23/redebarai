from . import content
from .models import SiteProfile


def site_info(request):
    """Dadus ne'ebé navbar no footer presiza iha pájina hotu."""
    return {
        "rbr": {
            "founded": content.FOUNDED,
            "founded_year": content.FOUNDED_YEAR,
            "member_orgs": content.MEMBER_ORGS,
            "slogans": content.SLOGANS,
            "external_links": content.EXTERNAL_LINKS,
        },
        "site": SiteProfile.load(),
    }
