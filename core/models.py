from django.db import models
from django.utils import timezone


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
    """Notísia advokasia."""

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


class CaseReport(models.Model):
    """Kazu rai no hela fatin ne'ebé komunidade hato'o liuhusi website."""

    class CaseType(models.TextChoices):
        DESPEJU = "despeju", "Despeju / hasai husi uma"
        DISPUTA = "disputa", "Disputa rai"
        LISAN = "lisan", "Rai lisan / kultura"
        PROJETU = "projetu", "Projetu dezenvolvimentu afeta rai"
        SELUK = "seluk", "Seluk"

    name = models.CharField("Naran", max_length=120, blank=True)
    phone = models.CharField("Telefone", max_length=30)
    municipality = models.CharField("Munisípiu", max_length=60)
    case_type = models.CharField("Tipu kazu", max_length=20, choices=CaseType.choices)
    description = models.TextField("Deskrisaun")
    created_at = models.DateTimeField(auto_now_add=True)
    handled = models.BooleanField("Trata ona", default=False)

    class Meta:
        ordering = ["-created_at"]
        verbose_name = "Relatóriu kazu"
        verbose_name_plural = "Relatóriu kazu"

    def __str__(self):
        return f"{self.get_case_type_display()} — {self.municipality}"
