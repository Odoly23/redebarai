import re

from django.core.exceptions import ValidationError
from django.db import models
from django.urls import reverse
from django.utils import timezone


DEFAULT_MAP_EMBED = (
    "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2360.5945143046624!2d125.56662091580151"
    "!3d-8.552167039098567!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d01e787e508725b"
    "%3A0x99f8d258c23d5d75!2sHaburas%20Foundation!5e1!3m2!1sen!2stl!4v1797404542496!5m2!1sen!2stl"
)
MAP_EMBED_RE = re.compile(r"^https://(www\.)?google\.com/maps/embed\?[^\s\"'<>]+$")


class SiteProfile(models.Model):
    """
    Informasaun instituisionál (ida de'it). Edita iha admin:
    enderesu sekretariadu, koordenada mapa, kontaktu no média sosiál.
    """

    address = models.TextField(
        "Enderesu sekretariadu",
        default="Fundasaun Haburas, Rua Celestino da Silva\nFarol, Díli, Timor-Leste",
        help_text="Enderesu kompletu ne'ebé mosu iha pájina Kontaktu no footer.",
    )
    # Koordenada aproximadu Farol, Díli — hadi'a iha admin ho fatin loos.
    latitude = models.DecimalField("Latitude", max_digits=9, decimal_places=6, default=-8.552167)
    longitude = models.DecimalField("Longitude", max_digits=9, decimal_places=6, default=125.566621)
    map_embed = models.TextField(
        "Google Maps embed", blank=True, default=DEFAULT_MAP_EMBED,
        help_text="Kola iframe tomak husi Google Maps (Fahe → Tama mapa) ka de'it URL https://www.google.com/maps/embed?... "
                  "Se mamuk, uza OpenStreetMap ho latitude/longitude.",
    )
    maps_link = models.URLField("Link Google Maps", blank=True, default="https://maps.google.com/?cid=11094848960684973429")
    hero_image = models.ImageField("Foto hero (uma pájina)", upload_to="site/", blank=True,
                                   help_text="Foto horizontál, minimu 1600 px luan. Se mamuk, uza foto atividade foun.")
    about_image = models.ImageField("Foto seksaun Kona-ba Ami", upload_to="site/", blank=True)
    impact_activity = models.ForeignKey(
        "Activity", verbose_name="Istória impaktu", null=True, blank=True, on_delete=models.SET_NULL,
        related_name="+", help_text="Atividade ne'ebé hatudu iha seksaun 'Istória impaktu'.",
    )
    impact_quote = models.CharField("Sitasaun istória impaktu", max_length=300, blank=True)
    impact_quote_by = models.CharField("Sé mak ko'alia", max_length=120, blank=True)
    office_hours = models.CharField(
        "Oras servisu", max_length=120, default="Segunda – Sesta, 08:30 – 17:00"
    )
    phone = models.CharField("Telefone sekretariadu", max_length=30, default="77163059")
    email = models.EmailField("Email sekretariadu", default="info@redebarai.org")
    whatsapp_1 = models.CharField("WhatsApp hotline 1", max_length=20, default="77163059")
    whatsapp_2 = models.CharField("WhatsApp hotline 2", max_length=20, default="77542969", blank=True)
    facebook_url = models.URLField("Facebook Page", blank=True,
                                   help_text="URL Facebook Page (mós uza ba embed). Ezemplu: https://www.facebook.com/RedebaRai")
    youtube_url = models.URLField("YouTube", blank=True)
    instagram_url = models.URLField("Instagram", blank=True)

    class Meta:
        verbose_name = "Perfil instituisaun"
        verbose_name_plural = "Perfil instituisaun"

    def __str__(self):
        return "Perfil Rede ba Rai"

    def save(self, *args, **kwargs):
        self.pk = 1  # singleton
        super().save(*args, **kwargs)

    @classmethod
    def load(cls):
        obj, _ = cls.objects.get_or_create(pk=1)
        return obj

    @property
    def socials(self):
        return [(label, icon, url) for label, icon, url in (
            ("Facebook", "bi-facebook", self.facebook_url),
            ("YouTube", "bi-youtube", self.youtube_url),
            ("Instagram", "bi-instagram", self.instagram_url),
        ) if url]

    def clean(self):
        embed = (self.map_embed or "").strip()
        if embed.startswith("<"):
            m = re.search(r'src="([^"]+)"', embed)
            embed = m.group(1) if m else ""
        embed = embed.replace("&amp;", "&")
        if embed and not MAP_EMBED_RE.match(embed):
            raise ValidationError({"map_embed": "Aseita de'it iframe ka URL https://www.google.com/maps/embed?..."})
        self.map_embed = embed

    @property
    def map_embed_url(self):
        if self.map_embed and MAP_EMBED_RE.match(self.map_embed):
            return self.map_embed
        lat, lng = float(self.latitude), float(self.longitude)
        d = 0.006
        return (
            "https://www.openstreetmap.org/export/embed.html"
            f"?bbox={lng - d}%2C{lat - d}%2C{lng + d}%2C{lat + d}&layer=mapnik&marker={lat}%2C{lng}"
        )

    @property
    def map_link(self):
        if self.maps_link:
            return self.maps_link
        return f"https://www.openstreetmap.org/?mlat={self.latitude}&mlon={self.longitude}#map=17/{self.latitude}/{self.longitude}"


class HeroSlide(models.Model):
    """Slide iha hero uma pájina."""

    title = models.CharField("Títulu", max_length=200)
    subtitle = models.CharField("Testu badak", max_length=300, blank=True)
    image = models.ImageField(
        "Imajen", upload_to="slides/",
        help_text="Foto horizontál, minimu 1920×1080. Foto atividade ho komunidade di'ak liu.",
    )
    image_credit = models.CharField("Kréditu foto", max_length=120, blank=True)
    button_text = models.CharField("Testu butaun", max_length=60, blank=True)
    button_url = models.CharField("Link butaun", max_length=255, blank=True)
    order = models.PositiveSmallIntegerField("Orden", default=0)
    is_active = models.BooleanField("Ativu", default=True)

    class Meta:
        ordering = ["order", "-id"]
        verbose_name = "Slide hero"
        verbose_name_plural = "Slide hero"

    def __str__(self):
        return self.title


class Partner(models.Model):
    """Parseiru no doadór Rede ba Rai."""

    class Kind(models.TextChoices):
        DOADOR = "doador", "Doadór"
        PARSEIRU = "parseiru", "Parseiru"
        REDE = "rede", "Rede nasionál / internasionál"

    name = models.CharField("Naran", max_length=160)
    kind = models.CharField("Tipu", max_length=20, choices=Kind.choices, default=Kind.PARSEIRU)
    logo = models.ImageField("Logo", upload_to="parseiru/", blank=True)
    website = models.URLField("Website", blank=True)
    description = models.TextField("Kooperasaun", blank=True, help_text="Iha área saida mak servisu hamutuk.")
    since_year = models.PositiveSmallIntegerField("Hahú tinan", null=True, blank=True)
    order = models.PositiveSmallIntegerField("Orden", default=0)
    is_active = models.BooleanField("Ativu", default=True)

    class Meta:
        ordering = ["kind", "order", "name"]
        verbose_name = "Parseiru / doadór"
        verbose_name_plural = "Parseiru no doadór"

    def __str__(self):
        return self.name


class Activity(models.Model):
    """Atividade kampu: 1 atividade = foto 5 (kolajen) + informasaun detallu."""

    class Category(models.TextChoices):
        ADVOKASIA = "advokasia", "Advokasia"
        TREINAMENTU = "treinamentu", "Treinamentu Lei ba Rai"
        KONSULTASAUN = "konsultasaun", "Konsultasaun Públiku"
        KAZU = "kazu", "Akompañamentu Kazu"

    title = models.CharField("Títulu", max_length=200)
    slug = models.SlugField(unique=True)
    date = models.DateField("Data atividade", default=timezone.localdate)
    municipality = models.CharField("Munisípiu", max_length=60)
    suku = models.CharField("Suku / fatin", max_length=120, blank=True)
    category = models.CharField("Kategoria", max_length=20, choices=Category.choices)
    implementers = models.CharField(
        "Organizasaun implementadór", max_length=255, blank=True,
        help_text="Separa ho vírgula. Ezemplu: Ass. HAK, KSI, MDI",
    )
    findings = models.TextField("Rezultadu / buat ne'ebé hetan iha kampu")
    body = models.TextField("Relatóriu kompletu", blank=True)
    is_published = models.BooleanField("Publika", default=True)

    class Meta:
        ordering = ["-date"]
        verbose_name = "Atividade"
        verbose_name_plural = "Atividade"

    def __str__(self):
        return self.title

    def get_absolute_url(self):
        return reverse("core:activity", args=[self.slug])

    @property
    def implementer_list(self):
        return [x.strip() for x in self.implementers.split(",") if x.strip()]


class ActivityPhoto(models.Model):
    activity = models.ForeignKey(Activity, related_name="photos", on_delete=models.CASCADE)
    image = models.ImageField("Foto", upload_to="atividade/%Y/")
    caption = models.CharField("Legenda", max_length=255, blank=True)
    order = models.PositiveSmallIntegerField("Orden", default=0,
                                             help_text="Foto 1 mak foto prinsipál (boot) iha kolajen.")

    class Meta:
        ordering = ["order", "id"]
        verbose_name = "Foto"
        verbose_name_plural = "Foto (rekomenda 5)"

    def __str__(self):
        return self.caption or f"Foto {self.pk}"


class Member(models.Model):
    """Diretóriu membru Rede ba Rai."""

    class Kind(models.TextChoices):
        PERMANENTE = "permanente", "Membru Permanente"
        ASOSIADU = "asosiadu", "Membru Asosiadu"
        INDIVIDU = "individu", "Membru Individu"

    name = models.CharField("Naran", max_length=160)
    acronym = models.CharField("Sigla", max_length=30, blank=True)
    kind = models.CharField("Kategoria", max_length=20, choices=Kind.choices, default=Kind.PERMANENTE)
    municipality = models.CharField("Munisípiu baze", max_length=60, blank=True,
                                    help_text="Hakerek 'Nasionál' se servisu iha munisípiu barak.")
    focus_kazu = models.BooleanField("Fokus: akompañamentu kazu", default=False)
    focus_legal = models.BooleanField("Fokus: lei no polítika", default=False)
    focus_edukasaun = models.BooleanField("Fokus: edukasaun & mobilizasaun", default=False)
    focus_feto = models.BooleanField("Fokus: direitu feto", default=False)
    focus_agrikultura = models.BooleanField("Fokus: agrikultura", default=False)
    focus_ambiente = models.BooleanField("Fokus: ambiente", default=False)
    website = models.URLField("Website", blank=True)
    logo = models.ImageField("Logo", upload_to="membru/", blank=True)
    order = models.PositiveSmallIntegerField("Orden", default=0)
    is_active = models.BooleanField("Ativu", default=True)

    class Meta:
        ordering = ["order", "name"]
        verbose_name = "Membru"
        verbose_name_plural = "Membru"

    def __str__(self):
        return self.name

    @property
    def focus(self):
        return [k for k, on in (("kazu", self.focus_kazu), ("lei", self.focus_legal),
                                ("edukasaun", self.focus_edukasaun), ("feto", self.focus_feto),
                                ("agrikultura", self.focus_agrikultura), ("ambiente", self.focus_ambiente)) if on]

    @property
    def mark(self):
        """Sigla ba marka kartaun (ezemplu 'HAK'); se mamuk, letra dahuluk husi naran."""
        if self.acronym:
            return self.acronym[:4]
        words = [w for w in re.split(r"[\s'’]+", self.name) if w]
        if len(words) > 1:
            return "".join(w[0] for w in words[:3]).upper()
        return self.name[:3].upper()


class Document(models.Model):
    """Submisaun, relatóriu peskiza no dokumentu advokasia."""

    class Category(models.TextChoices):
        SUBMISAUN = "submisaun", "Submisaun & pareser"
        CEDAW = "cedaw", "Relatóriu UN CEDAW"
        PESKIZA = "peskiza", "Peskiza & info sheet"
        ADVOKASIA = "advokasia", "Relatóriu despeju & advokasia"

    title = models.CharField("Títulu", max_length=255)
    category = models.CharField("Kategoria", max_length=20, choices=Category.choices)
    summary = models.TextField("Rezumu", blank=True)
    published_on = models.DateField("Data publikasaun", default=timezone.localdate, null=True, blank=True,
                                    help_text="Husik mamuk se la hatene data.")
    language = models.CharField(
        "Lian dokumentu", max_length=40, default="TET", blank=True,
        help_text="Kódigu lian separa ho vírgula: TET, PT, EN, ID",
    )
    file = models.FileField("Arkivu", upload_to="dokumentus/", blank=True)
    external_url = models.URLField("Link seluk", blank=True)
    is_published = models.BooleanField("Publika", default=True)

    class Meta:
        ordering = [models.F("published_on").desc(nulls_last=True), "-id"]
        verbose_name = "Dokumentu"
        verbose_name_plural = "Dokumentus"

    def __str__(self):
        return self.title

    @property
    def url(self):
        return self.file.url if self.file else self.external_url

    @property
    def language_codes(self):
        return [x.strip().upper() for x in self.language.split(",") if x.strip()]


class NewsPost(models.Model):
    """Notísia no informasaun."""

    title = models.CharField("Títulu", max_length=255)
    slug = models.SlugField(unique=True)
    excerpt = models.TextField("Rezumu badak", max_length=400)
    body = models.TextField("Konteúdu", blank=True)
    municipality = models.CharField("Munisípiu", max_length=60, blank=True)
    image = models.ImageField("Imajen", upload_to="notisia/", blank=True)
    image_url = models.URLField("Imajen (link)", max_length=500, blank=True,
                                help_text="Uza de'it se la upload imajen (ezemplu imajen husi website WordPress uluk).")
    category = models.CharField("Kategoria", max_length=60, blank=True, default="Notísia")
    published_on = models.DateField("Data", default=timezone.localdate)
    is_published = models.BooleanField("Publika", default=True)
    wp_id = models.PositiveIntegerField("ID WordPress", null=True, blank=True, unique=True, editable=False)

    class Meta:
        ordering = ["-published_on", "-id"]
        verbose_name = "Notísia"
        verbose_name_plural = "Notísia"

    def __str__(self):
        return self.title

    def get_absolute_url(self):
        return reverse("core:news_detail", args=[self.slug])

    @property
    def image_src(self):
        return self.image.url if self.image else self.image_url


class ContactMessage(models.Model):
    """Pergunta jerál ba sekretariadu (la'ós relatóriu kazu — kazu iha sub-sistema rasik)."""

    name = models.CharField("Naran", max_length=120)
    contact = models.CharField("Email ka telefone", max_length=150)
    organization = models.CharField("Organizasaun", max_length=150, blank=True)
    subject = models.CharField("Asuntu", max_length=150)
    message = models.TextField("Mensajen")
    created_at = models.DateTimeField(auto_now_add=True)
    answered = models.BooleanField("Responde ona", default=False)

    class Meta:
        ordering = ["-created_at"]
        verbose_name = "Mensajen kontaktu"
        verbose_name_plural = "Mensajen kontaktu"

    def __str__(self):
        return f"{self.subject} — {self.name}"


class CaseReport(models.Model):
    """Pengaduan kazu rai husi sidadaun (modal 'Hato'o Kazu')."""

    class CaseType(models.TextChoices):
        DESPEJU = "despeju", "Despeju / hasai husi uma"
        DISPUTA = "disputa", "Disputa rai"
        LISAN = "lisan", "Rai lisan / kultura"
        PROJETU = "projetu", "Projetu dezenvolvimentu afeta rai"
        SELUK = "seluk", "Seluk"

    name = models.CharField("Naran", max_length=120, blank=True)
    phone = models.CharField("Telefone / WhatsApp", max_length=30)
    municipality = models.CharField("Munisípiu", max_length=60)
    suku = models.CharField("Suku / aldeia", max_length=120, blank=True)
    case_type = models.CharField("Tipu kazu", max_length=20, choices=CaseType.choices)
    description = models.TextField("Deskrisaun")
    created_at = models.DateTimeField(auto_now_add=True)
    handled = models.BooleanField("Trata ona", default=False)

    class Meta:
        ordering = ["-created_at"]
        verbose_name = "Pengaduan kazu"
        verbose_name_plural = "Pengaduan kazu"

    def __str__(self):
        return f"{self.get_case_type_display()} — {self.municipality}"


class NewsletterSubscriber(models.Model):
    """Ema ne'ebé subskreve newsletter husi uma pájina."""

    email = models.EmailField("Email", unique=True)
    created_at = models.DateTimeField(auto_now_add=True)
    is_active = models.BooleanField("Ativu", default=True)

    class Meta:
        ordering = ["-created_at"]
        verbose_name = "Subskritór newsletter"
        verbose_name_plural = "Newsletter"

    def __str__(self):
        return self.email
