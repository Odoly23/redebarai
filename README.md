# Rede ba Rai — redebarai.org

Website ofisiál **Rede ba Rai (RbR)**, koligasaun sosiedade sivíl ba direitu rai no hela fatin iha Timor-Leste (hari'i 12 Marsu 2001).

Django (kompatível **5.2 LTS** no **6.1**) + **Bootstrap 5.3.9** + Bootstrap Icons 1.13.2 (CDN ho SRI). La uza library JavaScript seluk — `static/js/rbr.js` ki'ik liu 2 KB.

## Hahú (development)

```bash
python -m venv .venv && source .venv/bin/activate
pip install -r requirements.txt
python manage.py migrate
python manage.py createsuperuser
python manage.py runserver
```

Loke http://127.0.0.1:8000 (website) no http://127.0.0.1:8000/admin.

Website ne'e ba **informasaun instituisionál** de'it. Relatóriu kazu rai iha sub-sistema rasik.

Testu: `python manage.py test`

## Estrutura

```
config/                 settings, urls (i18n set_language iha /i18n/)
core/
  content.py            konteúdu estátiku: slogan, valor 9, programa 3, sekretariadu, ezemplu
  models.py             SiteProfile (enderesu & mapa), HeroSlide, Partner, GalleryAlbum/Photo,
                        Document, NewsPost, ContactMessage
  forms.py              ContactForm (ho honeypot anti-spam)
  views.py              home, about, partners, gallery, album, documents, news, contact
  middleware.py         Tetum default; lian muda liuhusi cookie de'it
  context_processors.py dadus ba navbar/footer/modal
templates/
  base.html             kerangka, SEO/OG meta, CDN Bootstrap
  home.html             uma pájina: hero slider, vizaun, programa, galeria, informasaun, parseiru, lokasi
  pages/                about, partners, gallery, album (lightbox), documents, news_list, news_detail, contact
  partials/             navbar, footer, page_header, emblem, slogan_band, program_tabs,
                        album_tile, partner_card/logo, location_band, pagination…
static/
  css/rbr-custom.css    tema tomak (tokens iha :root)
  js/rbr.js             simbolu interativu, kontrolu slider, lightbox
  img/logo-rbr.svg      logo (ida-ne'e interpretasaun — troka ho ofisiál)
  img/placeholder-*.svg imajen ezemplu ba slider/galeria bainhira seidauk iha foto
locale/tet/             katálogu Tetum (mamuk) para Django rekoñese "tet"
```

## Atu troka / kompleta

- **Enderesu & mapa sekretariadu:** admin → *Perfil instituisaun* (enderesu, latitude/longitude, oras servisu, Facebook).
- **Hero slider:** admin → *Slide hero* (foto horizontál 1920×1080). Se mamuk, slide ezemplu mak mosu.
- **Galeria:** admin → *Álbun galeria* (foto kapa + foto barak iha laran).
- **Parseiru & doadór:** admin → *Parseiru no doadór* (tipu: doadór / parseiru / rede, logo, website).

- **Logo ofisiál:** troka `static/img/logo-rbr.svg` (no `templates/partials/emblem.html` se hakarak simbolu interativu tuir desenhu ofisiál). Rai ho naran hanesan ka atualiza `{% static %}` iha navbar/footer/base.
- **Tradusaun PT / ID / EN:** butaun lian funsiona ona (cookie `django_language`). Atu konteúdu muda, falun testu ho `{% translate %}` no halo `makemessages` / `compilemessages`.
- **Email formuláriu kontaktu:** define `RBR_CONTACT_EMAIL` no `DJANGO_EMAIL_BACKEND` (SMTP) iha produsaun.

## Produsaun (variavel ambiente)

`DJANGO_SECRET_KEY`, `DJANGO_DEBUG=0`, `DJANGO_ALLOWED_HOSTS`, `DJANGO_CSRF_TRUSTED_ORIGINS`, `RBR_CONTACT_EMAIL`, `DJANGO_EMAIL_BACKEND`, `DJANGO_DEFAULT_FROM_EMAIL`. Hala'o `python manage.py collectstatic`.
