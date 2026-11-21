from django.test import TestCase
from django.urls import reverse

from .models import CaseReport, Document


class HomePageTests(TestCase):
    def test_home_renders_in_tetum_with_fallback_content(self):
        r = self.client.get(reverse("core:home"), HTTP_ACCEPT_LANGUAGE="en")
        self.assertEqual(r.status_code, 200)
        self.assertContains(r, 'lang="tet"')
        self.assertContains(r, "Rai mak dignidade")
        self.assertContains(r, "Komisaun C")  # {% empty %} fallback
        self.assertContains(r, "Ekipa Tau Matan")

    def test_documents_loop_replaces_fallback(self):
        Document.objects.create(title="Submisaun OJE teste", category="submisaun")
        r = self.client.get(reverse("core:home"))
        self.assertContains(r, "Submisaun OJE teste")
        self.assertNotContains(r, "kona-ba Orsamentu Jerál Estadu</h3>")

    def test_language_switch_sets_cookie(self):
        r = self.client.post(reverse("set_language"), {"language": "pt", "next": "/"})
        self.assertEqual(r.status_code, 302)
        r = self.client.get(reverse("core:home"))
        self.assertContains(r, 'lang="pt"')


class CaseReportTests(TestCase):
    def test_valid_case_is_saved(self):
        r = self.client.post(reverse("core:case_report"), {
            "phone": "77123456", "municipality": "Ermera", "case_type": "despeju",
            "description": "Família 12 hetan ameasa despeju.", "consent": "on",
        })
        self.assertEqual(r.status_code, 302)
        self.assertEqual(CaseReport.objects.count(), 1)

    def test_invalid_case_reopens_modal_with_errors(self):
        r = self.client.post(reverse("core:case_report"), {"phone": ""})
        self.assertEqual(r.status_code, 400)
        self.assertContains(r, "data-open-case-modal", status_code=400)
        self.assertContains(r, "is-invalid", status_code=400)
        self.assertEqual(CaseReport.objects.count(), 0)
