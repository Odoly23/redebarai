from django.db import models
from django.urls import reverse
from django.utils import timezone


class SiteProfile(models.Model):
    """
    Informasaun instituisionál (ida de'it). Edita iha admin:
    enderesu sekretariadu, koordenada mapa, kontaktu no média sosiál.
    """

    address = models.TextField(
        "Enderesu sekretariadu",
        default="Díli, Timor-Leste",
        help_text="Enderesu kompletu ne'ebé mosu iha pájina Kontaktu no footer.",
    )
    latitude = models.DecimalField("Latitude", max_digits=9, decimal_places=6, default=-8.556900)
    longitude = models.DecimalField("Longitude", max_digits=9, decimal_places=6, default=125.560300)
    office_hours = models.CharField(
        "Oras servisu", max_length=120, default="Segunda – Sesta, 08:30 – 17:00"
    )
    phone = models.CharField("Telefone sekretariadu", max_length=30, default="77811481")
    email = models.EmailField("Email sekretariadu", default="vieiraloivacho@gmail.com")
    facebook_url = models.URLField("Facebook", blank=True)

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
    def map_embed_url(self):
        lat, lng = float(self.latitude), float(self.longitude)
        d = 0.006
        return (
            "https://www.openstreetmap.org/export/embed.html"
            f"?bbox={lng - d}%2C{lat - d}%2C{lng + d}%2C{lat + d}&layer=mapnik&marker={lat}%2C{lng}"
        )

    @property
    def map_link(self):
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


class GalleryAlbum(models.Model):
    """Álbun atividade (formasaun, vizita kazu, audiénsia, kampaña…)."""

    class Category(models.TextChoices):
        EDUKASAUN = "edukasaun", "Edukasaun legál"
        KAZU = "kazu", "Akompañamentu kazu"
        ADVOKASIA = "advokasia", "Advokasia & polítika"
        REDE = "rede", "Enkontru rede"

    title = models.CharField("Títulu", max_length=200)
    slug = models.SlugField(unique=True)
    category = models.CharField("Kategoria", max_length=20, choices=Category.choices)
    municipality = models.CharField("Munisípiu", max_length=60, blank=True)
    date = models.DateField("Data atividade", default=timezone.localdate)
    description = models.TextField("Deskrisaun", blank=True)
    cover = models.ImageField("Foto kapa", upload_to="galeria/kapa/")
    is_published = models.BooleanField("Publika", default=True)

    class Meta:
        ordering = ["-date"]
        verbose_name = "Álbun galeria"
        verbose_name_plural = "Álbun galeria"

    def __str__(self):
        return self.title

    def get_absolute_url(self):
        return reverse("core:album", args=[self.slug])


class GalleryPhoto(models.Model):
    album = models.ForeignKey(GalleryAlbum, related_name="photos", on_delete=models.CASCADE)
    image = models.ImageField("Foto", upload_to="galeria/")
    caption = models.CharField("Legenda", max_length=255, blank=True)
    order = models.PositiveSmallIntegerField("Orden", default=0)

    class Meta:
        ordering = ["order", "id"]
        verbose_name = "Foto"
        verbose_name_plural = "Foto"

    def __str__(self):
        return self.caption or f"Foto {self.pk}"


class Document(models.Model):
    """Submisaun, relatóriu peskiza no dokumentu advokasia."""

    class Category(models.TextChoices):
        SUBMISAUN = "submisaun", "Submisaun Parlamentu / OJE"
        PESKIZA = "peskiza", "Relatóriu Peskiza"
        ADVOKASIA = "advokasia", "Advokasia Kazu"

    title = models.CharField("Títulu", max_length=255)
    category = models.CharField("Kategoria", max_length=20, choices=Category.choices)
    summary = models.TextField("Rezumu", blank=True)
    published_on = models.DateField("Data publikasaun", default=timezone.localdate)
    language = models.CharField("Lian", max_length=40, default="Tetum")
    file = models.FileField("Arkivu", upload_to="dokumentus/", blank=True)
    external_url = models.URLField("Link seluk", blank=True)
    is_published = models.BooleanField("Publika", default=True)

    class Meta:
        ordering = ["-published_on"]
        verbose_name = "Dokumentu"
        verbose_name_plural = "Dokumentus"

    def __str__(self):
        return self.title

    @property
    def url(self):
        return self.file.url if self.file else self.external_url


class NewsPost(models.Model):
    """Notísia no informasaun."""

    title = models.CharField("Títulu", max_length=255)
    slug = models.SlugField(unique=True)
    excerpt = models.TextField("Rezumu badak", max_length=400)
    body = models.TextField("Konteúdu", blank=True)
    municipality = models.CharField("Munisípiu", max_length=60, blank=True)
    image = models.ImageField("Imajen", upload_to="notisia/", blank=True)
    published_on = models.DateField("Data", default=timezone.localdate)
    is_published = models.BooleanField("Publika", default=True)

    class Meta:
        ordering = ["-published_on"]
        verbose_name = "Notísia"
        verbose_name_plural = "Notísia"

    def __str__(self):
        return self.title

    def get_absolute_url(self):
        return reverse("core:news_detail", args=[self.slug])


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
