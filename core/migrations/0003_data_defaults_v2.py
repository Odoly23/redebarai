from decimal import Decimal

from django.db import migrations

LANG_MAP = {"tetum": "TET", "tetun": "TET", "português": "PT", "portugues": "PT",
            "english": "EN", "inglés": "EN", "bahasa indonesia": "ID", "indonézia": "ID"}


def forwards(apps, schema_editor):
    SiteProfile = apps.get_model("core", "SiteProfile")
    for p in SiteProfile.objects.all():
        if p.address.strip() == "Díli, Timor-Leste":
            p.address = "Fundasaun Haburas, Rua Celestino da Silva\nFarol, Díli, Timor-Leste"
        if p.latitude == Decimal("-8.556900") and p.longitude == Decimal("125.560300"):
            p.latitude, p.longitude = Decimal("-8.554500"), Decimal("125.564000")
        p.save()
    Document = apps.get_model("core", "Document")
    for d in Document.objects.all():
        codes = [LANG_MAP.get(x.strip().lower(), x.strip().upper()) for x in d.language.replace("/", ",").split(",")]
        d.language = ", ".join(c for c in codes if c) or "TET"
        d.save(update_fields=["language"])


class Migration(migrations.Migration):
    dependencies = [("core", "0002_portal_v2")]
    operations = [migrations.RunPython(forwards, migrations.RunPython.noop)]
