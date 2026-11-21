from django import forms

from . import content
from .models import CaseReport


class CaseReportForm(forms.ModelForm):
    municipality = forms.ChoiceField(
        label="Munisípiu",
        choices=[("", "Hili munisípiu")] + [(m, m) for m in content.MUNICIPALITIES + ["Ataúru"]],
    )
    consent = forms.BooleanField(
        label="Ha'u konkorda Ekipa Kazu Rede ba Rai kontaktu ha'u kona-ba kazu ne'e.",
        required=True,
    )

    class Meta:
        model = CaseReport
        fields = ["name", "phone", "municipality", "case_type", "description"]
        labels = {
            "name": "Ita-nia naran (bele la hakerek)",
            "phone": "Númeru telefone",
            "case_type": "Kazu saida",
            "description": "Konta badak kona-ba kazu",
        }
        widgets = {
            "phone": forms.TextInput(attrs={"inputmode": "tel", "autocomplete": "tel", "placeholder": "77xx xxxx"}),
            "name": forms.TextInput(attrs={"autocomplete": "name"}),
            "description": forms.Textarea(attrs={
                "rows": 4,
                "placeholder": "Fatin ne'ebé (suku, aldeia), família hira afetadu, no buat saida mak akontese.",
            }),
        }

    def __init__(self, *args, **kwargs):
        super().__init__(*args, **kwargs)
        self.fields["case_type"].choices = [("", "Hili tipu kazu")] + list(CaseReport.CaseType.choices)
        for name, field in self.fields.items():
            css = "form-check-input" if name == "consent" else (
                "form-select" if isinstance(field.widget, forms.Select) else "form-control"
            )
            field.widget.attrs["class"] = css

    def full_clean(self):
        super().full_clean()
        for name in self.errors:
            if name in self.fields:
                w = self.fields[name].widget
                w.attrs["class"] = w.attrs.get("class", "") + " is-invalid"
                w.attrs["aria-invalid"] = "true"
