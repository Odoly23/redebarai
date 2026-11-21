from datetime import date

from django.core.files.uploadedfile import SimpleUploadedFile
from django.test import TestCase, override_settings
from django.urls import reverse

from .models import ContactMessage, GalleryAlbum, GalleryPhoto, NewsPost, Partner, SiteProfile

# 1×1 GIF ba teste upload imajen
GIF = (b"GIF89a\x01\x00\x01\x00\x80\x00\x00\x00\x00\x00\xff\xff\xff!\xf9\x04\x01\x00\x00\x00\x00,"
       b"\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02D\x01\x00;")


def img(name="a.gif"):
    return SimpleUploadedFile(name, GIF, content_type="image/gif")


class PagesTests(TestCase):
    def test_all_pages_render(self):
        for name in ["home", "about", "partners", "gallery", "documents", "news", "contact"]:
            with self.subTest(page=name):
                r = self.client.get(reverse(f"core:{name}"))
                self.assertEqual(r.status_code, 200)

    def test_home_is_tetum_with_fallback_slider_and_gallery(self):
        r = self.client.get(reverse("core:home"), HTTP_ACCEPT_LANGUAGE="en")
        self.assertContains(r, 'lang="tet"')
        self.assertContains(r, "rbrHeroCarousel")
        self.assertContains(r, "placeholder-1.svg")
        self.assertContains(r, "Galeria atividade")
        self.assertNotContains(r, "rbrCaseModal")  # kazu iha sub-sistema rasik

    def test_about_has_profile_sections(self):
        r = self.client.get(reverse("core:about"))
        for anchor in ['id="simbolu"', 'id="vizaun-misaun"', 'id="valor"', 'id="programa"', 'id="membru"', 'id="sekretariadu"']:
            self.assertContains(r, anchor)

    def test_language_switch_sets_cookie(self):
        self.client.post(reverse("set_language"), {"language": "pt", "next": "/"})
        self.assertContains(self.client.get(reverse("core:home")), 'lang="pt"')

    def test_site_profile_drives_location(self):
        p = SiteProfile.load()
        p.address = "Rua Teste 12, Díli"
        p.save()
        r = self.client.get(reverse("core:contact"))
        self.assertContains(r, "Rua Teste 12")
        self.assertContains(r, "openstreetmap.org/export/embed.html")


@override_settings(MEDIA_ROOT="/tmp/rbr-test-media")
class ContentTests(TestCase):
    def test_partners_grouped_by_kind(self):
        Partner.objects.create(name="Doadór A", kind="doador")
        Partner.objects.create(name="Parseiru B", kind="parseiru")
        r = self.client.get(reverse("core:partners"))
        self.assertContains(r, "Doadór A")
        self.assertContains(r, "Parseiru B")

    def test_album_and_lightbox(self):
        a = GalleryAlbum.objects.create(title="Formasaun Ermera", slug="formasaun-ermera",
                                        category="edukasaun", municipality="Ermera", cover=img())
        GalleryPhoto.objects.create(album=a, image=img("b.gif"), caption="Grupu feto")
        r = self.client.get(reverse("core:gallery") + "?kategoria=edukasaun")
        self.assertContains(r, "Formasaun Ermera")
        r = self.client.get(a.get_absolute_url())
        self.assertContains(r, "rbrLightbox")
        self.assertContains(r, "Grupu feto")

    def test_news_detail(self):
        n = NewsPost.objects.create(title="Notísia teste", slug="notisia-teste", excerpt="Rezumu", published_on=date.today())
        self.assertContains(self.client.get(n.get_absolute_url()), "Notísia teste")


class ContactFormTests(TestCase):
    def test_valid_message_saved(self):
        r = self.client.post(reverse("core:contact"), {
            "name": "Ana", "contact": "ana@example.org", "subject": "Parseria", "message": "Bondia",
        })
        self.assertEqual(r.status_code, 302)
        self.assertEqual(ContactMessage.objects.count(), 1)

    def test_invalid_message_shows_errors(self):
        r = self.client.post(reverse("core:contact"), {"name": ""})
        self.assertEqual(r.status_code, 400)
        self.assertContains(r, "is-invalid", status_code=400)

    def test_honeypot_blocks_spam(self):
        self.client.post(reverse("core:contact"), {
            "name": "Bot", "contact": "x", "subject": "x", "message": "x", "website": "spam.example",
        })
        self.assertEqual(ContactMessage.objects.count(), 0)
