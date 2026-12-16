from datetime import date

from django.core.files.uploadedfile import SimpleUploadedFile
from django.test import TestCase, override_settings
from django.urls import reverse

from django.core.exceptions import ValidationError

from .models import (
    Activity, ActivityPhoto, CaseReport, ContactMessage, Document, Member, NewsletterSubscriber, NewsPost,
    Partner, SiteProfile,
)

GIF = (b"GIF89a\x01\x00\x01\x00\x80\x00\x00\x00\x00\x00\xff\xff\xff!\xf9\x04\x01\x00\x00\x00\x00,"
       b"\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02D\x01\x00;")


def img(name="a.gif"):
    return SimpleUploadedFile(name, GIF, content_type="image/gif")


class HomeTests(TestCase):
    def test_all_pages_render(self):
        for name in ["home", "activities", "documents", "news", "partners", "contact"]:
            with self.subTest(page=name):
                self.assertEqual(self.client.get(reverse(f"core:{name}")).status_code, 200)

    def test_home_has_all_sections_and_mobile_ui(self):
        r = self.client.get(reverse("core:home"))
        for marker in ['<!DOCTYPE html>', 'id="uma"', 'id="kona-ba-ami"', 'id="programa"', 'id="membru"',
                       'id="notisia"', 'id="publikasaun"', 'id="parseiru"', 'id="sekretariadu"', 'id="kontaktu"',
                       "offcanvas-end", "rbr-bottombar", "rbrCaseModal", "<style nonce=",
                       "rbr-bs", "data-totop", "Lei N.º 13/2017", "180", "Rai mak dignidade",
                       "google.com/maps/embed", "Haburas%20Foundation", "rbr-marquee", 'action="/newsletter/"']:
            self.assertContains(r, marker)

    def test_no_fake_examples_when_empty(self):
        r = self.client.get(reverse("core:home"))
        self.assertNotContains(r, "Suku Uma-Quic")
        self.assertNotContains(r, "rbr-tag rbr-tag--sample")
        self.assertContains(r, 'data-i18n="news_none"')
        self.assertNotContains(self.client.get(reverse("core:activities")), "Ezemplu")

    def test_program_coordinators(self):
        r = self.client.get(reverse("core:home"))
        for n in ["Domingos de Andrade", "Julio da Silva", "Hortencio Pedro Vieira"]:
            self.assertContains(r, n)

    def test_old_urls_redirect(self):
        self.assertEqual(self.client.get("/galeria/").status_code, 301)
        self.assertEqual(self.client.get("/dokumentus/").status_code, 301)

    def test_site_profile_address(self):
        self.assertIn("Rua Celestino da Silva", SiteProfile.load().address)


@override_settings(MEDIA_ROOT="/tmp/rbr-test-media")
class ContentTests(TestCase):
    def test_activity_collage_and_detail(self):
        a = Activity.objects.create(title="Treinamentu Ermera", slug="treinamentu-ermera", municipality="Ermera",
                                    suku="Suku Lauala", category="treinamentu", implementers="KSI, MDI",
                                    findings="Komunidade hetan informasaun.")
        for i in range(5):
            ActivityPhoto.objects.create(activity=a, image=img(f"p{i}.gif"), caption=f"Foto {i}", order=i)
        r = self.client.get(reverse("core:home"))
        self.assertContains(r, "Treinamentu Ermera")
        self.assertNotContains(r, "Suku Uma-Quic")
        self.assertContains(r, "rbr-ncard--feature")
        self.assertContains(r, "/media/_r/")  # foto atividade → WebP responsivu
        d = self.client.get(a.get_absolute_url())
        self.assertContains(d, "KSI, MDI")
        self.assertEqual(d.content.decode().count('data-lb-group="act-treinamentu-ermera"'), 1)

    def test_member_directory(self):
        Member.objects.create(name="Fundasaun Teste", municipality="Baukau", focus_kazu=True)
        r = self.client.get(reverse("core:home"))
        self.assertContains(r, 'data-focus="kazu"')
        self.assertContains(r, 'data-muni="Baukau"')
        self.assertContains(r, '<option value="Baukau">')

    def test_document_language_badges(self):
        Document.objects.create(title="Relatóriu CEDAW teste", category="cedaw", language="EN, PT",
                                external_url="https://example.org/a.pdf")
        r = self.client.get(reverse("core:documents") + "?kategoria=cedaw")
        self.assertContains(r, "Relatóriu CEDAW teste")
        self.assertContains(r, "<li>EN</li>")

    def test_partners_and_news(self):
        Partner.objects.create(name="Doadór A", kind="doador")
        self.assertContains(self.client.get(reverse("core:partners")), "Doadór A")
        n = NewsPost.objects.create(title="Notísia teste", slug="notisia-teste", excerpt="x", published_on=date.today())
        self.assertContains(self.client.get(n.get_absolute_url()), "Notísia teste")


class FormTests(TestCase):
    def test_case_report_saved(self):
        r = self.client.post(reverse("core:case_report"), {
            "phone": "77123456", "municipality": "Vikeke", "suku": "Uma-Quic", "case_type": "despeju",
            "description": "Família 12 hetan ameasa despeju.", "consent": "on",
        })
        self.assertEqual(r.status_code, 302)
        self.assertEqual(CaseReport.objects.count(), 1)

    def test_case_report_errors_reopen_modal(self):
        r = self.client.post(reverse("core:case_report"), {"phone": ""})
        self.assertEqual(r.status_code, 400)
        self.assertContains(r, "data-open-case-modal", status_code=400)
        self.assertContains(r, "is-invalid", status_code=400)

    def test_contact_message_and_honeypot(self):
        self.client.post(reverse("core:contact"), {"name": "Ana", "contact": "a@x.org", "subject": "S", "message": "M"})
        self.client.post(reverse("core:contact"), {"name": "Bot", "contact": "x", "subject": "x", "message": "x", "website": "spam"})
        self.assertEqual(ContactMessage.objects.count(), 1)


class V3Tests(TestCase):
    def test_newsletter_subscribe_and_honeypot(self):
        r = self.client.post(reverse("core:newsletter"), {"email": "Ana@Example.org", "next": "/#kontaktu"})
        self.assertRedirects(r, "/#kontaktu", fetch_redirect_response=False)
        self.assertTrue(NewsletterSubscriber.objects.filter(email="ana@example.org").exists())
        self.client.post(reverse("core:newsletter"), {"email": "bot@example.org", "website": "x"})
        self.assertFalse(NewsletterSubscriber.objects.filter(email="bot@example.org").exists())

    def test_newsletter_rejects_external_next(self):
        r = self.client.post(reverse("core:newsletter"), {"email": "b@example.org", "next": "https://evil.example/"})
        self.assertEqual(r["Location"], "/#kontaktu")

    def test_home_contact_form_saves(self):
        r = self.client.post(reverse("core:contact"), {
            "name": "Ana", "contact": "ana@example.org", "organization": "", "subject": "Mensajen husi uma pájina",
            "message": "Bondia", "next": "/#kontaktu"})
        self.assertRedirects(r, "/#kontaktu", fetch_redirect_response=False)
        self.assertEqual(ContactMessage.objects.count(), 1)

    def test_map_embed_accepts_iframe_and_rejects_other_hosts(self):
        site = SiteProfile.load()
        site.map_embed = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!abc" width="600"></iframe>'
        site.clean()
        self.assertEqual(site.map_embed, "https://www.google.com/maps/embed?pb=!1m18!abc")
        site.map_embed = "https://evil.example/maps/embed?pb=1"
        with self.assertRaises(ValidationError):
            site.clean()

    @override_settings(MEDIA_ROOT="/tmp/rbr-test-media")
    def test_partner_logos_on_home(self):
        Partner.objects.create(name="Doadór Logo", kind="doador", logo=img("logo.gif"), website="https://example.org")
        r = self.client.get(reverse("core:home"))
        self.assertContains(r, 'alt="Doadór Logo"')
        self.assertContains(r, "rbr-logogrid")

    def test_member_new_focus(self):
        Member.objects.create(name="Grupu Feto Baukau", municipality="Baukau", focus_feto=True)
        r = self.client.get(reverse("core:home"))
        self.assertContains(r, 'data-dir-muni-btn="Baukau"')
        self.assertContains(r, 'data-dir-focus="feto"')
        self.assertContains(r, ">GFB<")


class OfficialDataTests(TestCase):
    """Migrasaun 0005 tama membru 25 no publikasaun husi redebarai.org."""

    def test_members_and_documents_loaded(self):
        self.assertEqual(Member.objects.count(), 25)
        self.assertTrue(Member.objects.filter(acronym="KSI", focus_kazu=True).exists())
        self.assertGreaterEqual(Document.objects.count(), 15)
        r = self.client.get(reverse("core:home"))
        self.assertContains(r, "Kdadalak Sulimutu Institute")
        self.assertContains(r, "Infosheet husi Rede ba Rai")
        self.assertContains(r, "drive.google.com/file/d/1ZSTy5qD67jkwh4ItknSx_ruuh7YSyJSW")
        self.assertNotContains(r, "casino")


class ContactInfoTests(TestCase):
    def test_official_contact_everywhere(self):
        site = SiteProfile.load()
        self.assertEqual((site.email, site.phone, site.whatsapp_1), ("info@redebarai.org", "77163059", "77163059"))
        r = self.client.get(reverse("core:home"))
        self.assertContains(r, "mailto:info@redebarai.org")
        self.assertContains(r, "https://wa.me/67077163059")
        self.assertContains(r, "+670 77163059")


class WordPressCleanTests(TestCase):
    def test_hidden_spam_block_removed_and_html_sanitized(self):
        from core.management.commands.import_wordpress import HIDDEN_BLOCK_RE, SPAM_RE, autop
        from core.templatetags.rbr_tags import richtext
        raw = ('<p>Feto Sira Nia Direitu ba Rai</p><!-- wp:html --><div style="position: fixed; top: -4568px; '
               'left: -4039px;"><p><a href="https://x.example">casino online</a></p></div><!-- /wp:html -->')
        cleaned = HIDDEN_BLOCK_RE.sub("", raw)
        self.assertNotIn("casino", cleaned)
        self.assertIn("Feto Sira Nia Direitu ba Rai", cleaned)
        self.assertTrue(SPAM_RE.search("najnowsze kasyna online — wypłaty"))
        self.assertIn("<p>Liña 1<br>liña 2</p>", autop("Liña 1\nliña 2\n\nParágrafu 2"))
        out = str(richtext('<p onclick="x()">Ok <script>alert(1)</script><a href="javascript:x">l</a>'
                           '<img src="https://redebarai.org/a.jpg" onerror="x()"></p>'))
        for bad in ("onclick", "<script", "javascript:", "onerror"):
            self.assertNotIn(bad, out)
        self.assertIn('src="https://redebarai.org/a.jpg"', out)
        self.assertEqual(str(richtext("Liña\n\nfoun")), "<p>Liña</p>\n\n<p>foun</p>")

    def test_news_with_remote_image_and_category(self):
        NewsPost.objects.create(title="Notísia WP", slug="notisia-wp", excerpt="Rezumu", body="<p>Testu <b>forte</b></p>",
                                category="Workshop", image_url="https://redebarai.org/wp-content/uploads/a.jpg")
        r = self.client.get(reverse("core:news_detail", args=["notisia-wp"]))
        self.assertContains(r, "<b>forte</b>", html=False)
        self.assertContains(r, 'src="https://redebarai.org/wp-content/uploads/a.jpg"')
        h = self.client.get(reverse("core:home"))
        self.assertContains(h, 'data-news-cat="workshop"')


@override_settings(MEDIA_ROOT="/tmp/rbr-test-media-dl")
class DownloadImagesTests(TestCase):
    def setUp(self):
        import io
        import shutil
        from PIL import Image
        shutil.rmtree("/tmp/rbr-test-media-dl", ignore_errors=True)
        buf = io.BytesIO()
        Image.new("RGB", (40, 30), (30, 80, 40)).save(buf, "JPEG")
        self.jpeg = buf.getvalue()

    def _fake_open(self, mapping):
        import io

        class Resp(io.BytesIO):
            def __enter__(self):
                return self

            def __exit__(self, *a):
                return False

        def open_(url, timeout=30):
            if url not in mapping:
                raise OSError("404")
            return Resp(mapping[url])
        return open_

    def test_downloads_real_image_and_rejects_disguised_php(self):
        from unittest import mock
        from django.core.management import call_command
        good = "https://redebarai.org/wp-content/uploads/2020/10/foto.jpeg"
        bad = "http://redebarai.org/wp-content/uploads/2020/10/shell.jpg"
        p = NewsPost.objects.create(title="A", slug="a", excerpt="x", image_url=good,
                                    body=f'<p><img src="{good}"><img src="{bad}"></p>')
        mapping = {good: self.jpeg, bad: b"<?php system($_GET['c']); ?>"}
        with mock.patch("urllib.request.OpenerDirector.open", side_effect=lambda url, timeout=30: self._fake_open(mapping)(url)):
            call_command("download_wp_images", stdout=io_sink())
        p.refresh_from_db()
        self.assertEqual(p.image.name, "wp/2020/10/foto.jpeg")
        self.assertEqual(p.image_url, "")
        self.assertIn('src="/media/wp/2020/10/foto.jpeg"', p.body)
        self.assertIn(bad, p.body)  # fail la'ós imajen la rai, link la troka
        import os
        self.assertFalse(os.path.exists("/tmp/rbr-test-media-dl/wp/2020/10/shell.jpg"))

    def test_hero_slider_uses_real_photos_only(self):
        r = self.client.get(reverse("core:home"))
        self.assertNotContains(r, ".svg\"")
        self.assertContains(r, "rbr-hero--plain")
        NewsPost.objects.create(title="Foto", slug="foto", excerpt="x", image_url="https://redebarai.org/wp-content/uploads/a.jpg")
        r = self.client.get(reverse("core:home"))
        self.assertContains(r, 'id="rbrHeroSlider"')
        self.assertContains(r, 'src="https://redebarai.org/wp-content/uploads/a.jpg"')


def io_sink():
    import io
    return io.StringIO()



class SecurityTests(TestCase):
    def test_security_headers_and_no_cdn(self):
        r = self.client.get(reverse("core:home"))
        csp = r["Content-Security-Policy"]
        self.assertIn("script-src 'self' 'nonce-", csp)
        self.assertIn("frame-ancestors 'none'", csp)
        self.assertNotIn("unsafe-inline", csp)
        nonce = csp.split("'nonce-")[1].split("'")[0]
        self.assertContains(r, f'<script nonce="{nonce}">')
        self.assertIn("camera=()", r["Permissions-Policy"])
        self.assertEqual(r["X-Frame-Options"], "DENY")
        self.assertEqual(r["Cross-Origin-Opener-Policy"], "same-origin")
        body = r.content.decode()
        for cdn in ("cdn.jsdelivr.net", "unpkg.com", "fonts.googleapis.com"):
            self.assertNotIn(cdn, body)
        self.assertNotIn("<iframe", body)  # mapa karrega de'it bainhira klik

    def test_admin_login_throttle(self):
        from django.contrib.auth.models import User
        User.objects.create_superuser("admin", "a@example.org", "Password-forte-123!")
        url = reverse("admin:login")
        for _ in range(5):
            self.assertEqual(self.client.post(url, {"username": "admin", "password": "sala"}).status_code, 200)
        r = self.client.post(url, {"username": "admin", "password": "Password-forte-123!"})
        self.assertEqual(r.status_code, 429)
        self.assertTrue(User.objects.get().password.startswith("argon2"))
