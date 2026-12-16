from django import forms

from .models import CaseReport, ContactMessage


class ContactForm(forms.ModelForm):
    """Formuláriu kontaktu jerál ba sekretariadu."""

    website = forms.CharField(required=False, widget=forms.HiddenInput)  # honeypot anti-spam

    class Meta:
        model = ContactMessage
        fields = ["name", "contact", "organization", "subject", "message"]
        labels = {
            "name": "Ita-nia naran",
            "contact": "Email ka númeru telefone",
            "organization": "Organizasaun (se iha)",
            "subject": "Asuntu",
            "message": "Mensajen",
        }
        widgets = {
            "name": forms.TextInput(attrs={"autocomplete": "name"}),
            "message": forms.Textarea(attrs={"rows": 5}),
        }

    def __init__(self, *args, **kwargs):
        super().__init__(*args, **kwargs)
        for name, field in self.fields.items():
            if name != "website":
                field.widget.attrs["class"] = "form-control"

    def clean_website(self):
        if self.cleaned_data.get("website"):
            raise forms.ValidationError("Spam.")
        return ""

    def full_clean(self):
        super().full_clean()
        for name in self.errors:
            if name in self.fields:
                w = self.fields[name].widget
                w.attrs["class"] = w.attrs.get("class", "") + " is-invalid"
                w.attrs["aria-invalid"] = "true"


class CaseReportForm(forms.ModelForm):
    """Formuláriu pengaduan kazu rai (modal 'Hato'o Kazu')."""

    municipality = forms.ChoiceField(label="Munisípiu", choices=[])
    consent = forms.BooleanField(
        label="Ha'u konkorda Ekipa Kazu Rede ba Rai kontaktu ha'u kona-ba kazu ne'e.", required=True,
    )
    website = forms.CharField(required=False, widget=forms.HiddenInput)  # honeypot

    class Meta:
        model = CaseReport
        fields = ["name", "phone", "municipality", "suku", "case_type", "description"]
        labels = {
            "name": "Ita-nia naran (bele la hakerek)",
            "phone": "Telefone / WhatsApp",
            "suku": "Suku / aldeia",
            "case_type": "Kazu saida",
            "description": "Konta badak kona-ba kazu",
        }
        widgets = {
            "phone": forms.TextInput(attrs={"inputmode": "tel", "autocomplete": "tel", "placeholder": "77xx xxxx"}),
            "name": forms.TextInput(attrs={"autocomplete": "name"}),
            "description": forms.Textarea(attrs={
                "rows": 4,
                "placeholder": "Família hira afetadu, sé mak involve, no buat saida mak akontese.",
            }),
        }

    def __init__(self, *args, **kwargs):
        from . import content
        super().__init__(*args, **kwargs)
        self.fields["municipality"].choices = [("", "Hili munisípiu")] + [
            (m, m) for m in content.MUNICIPALITIES + ["Ataúru"]
        ]
        self.fields["case_type"].choices = [("", "Hili tipu kazu")] + list(CaseReport.CaseType.choices)
        for name, field in self.fields.items():
            if name == "website":
                continue
            field.widget.attrs["class"] = "form-check-input" if name == "consent" else (
                "form-select" if isinstance(field.widget, forms.Select) else "form-control"
            )

    def clean_website(self):
        if self.cleaned_data.get("website"):
            raise forms.ValidationError("Spam.")
        return ""

    def full_clean(self):
        super().full_clean()
        for name in self.errors:
            if name in self.fields:
                w = self.fields[name].widget
                w.attrs["class"] = w.attrs.get("class", "") + " is-invalid"
                w.attrs["aria-invalid"] = "true"


class NewsletterForm(forms.Form):
    email = forms.EmailField(max_length=254)
    website = forms.CharField(required=False)  # honeypot

    def clean_website(self):
        if self.cleaned_data.get("website"):
            raise forms.ValidationError("Spam.")
        return ""
