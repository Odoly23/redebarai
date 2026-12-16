from . import content
from .forms import CaseReportForm
from .models import SiteProfile


def site_info(request):
    """Dadus ne'ebé navbar, footer, bottom bar no modal kazu presiza iha pájina hotu."""
    site = SiteProfile.load()
    base = f"{request.scheme}://{request.get_host()}"
    org = {
        "@context": "https://schema.org",
        "@type": "NGO",
        "name": "Rede ba Rai",
        "alternateName": "Land Network Timor-Leste",
        "url": base + "/",
        "logo": base + "/static/img/logo-rbr.png",
        "foundingDate": "2001-03-12",
        "email": site.email,
        "telephone": "+670" + site.phone,
        "address": {"@type": "PostalAddress", "streetAddress": site.address.replace("\n", ", "),
                    "addressLocality": "Díli", "addressCountry": "TL"},
        "areaServed": "Timor-Leste",
        "sameAs": [u for _, _, u in site.socials],
    }
    return {
        "jsonld_org": org,
        "rbr": {
            "founded": content.FOUNDED,
            "founded_year": content.FOUNDED_YEAR,
            "member_orgs": content.MEMBER_ORGS,
            "slogans": content.SLOGANS,
            "external_links": content.EXTERNAL_LINKS,
        },
        "site": site,
        "case_form": CaseReportForm(),
    }
