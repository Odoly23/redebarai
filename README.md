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

Loke http://127.0.0.1:8000 (website) no http://127.0.0.1:8000/admin (aumenta Dokumentus, Notísia, haree Relatóriu kazu).

Testu: `python manage.py test`

## Estrutura

```
config/                 settings, urls (i18n set_language iha /i18n/)
core/
  content.py            konteúdu estátiku: slogan, valor 9, programa 3, sekretariadu, link
  models.py             Document, NewsPost, CaseReport
  forms.py              CaseReportForm (modal "Hato'o Kazu")
  views.py              home, case_report (funsiona mós sein JS)
  middleware.py         Tetum default; lian muda liuhusi cookie de'it
  context_processors.py dadus ba navbar/footer/modal
templates/
  base.html             kerangka, SEO/OG meta, CDN Bootstrap
  home.html             uma pájina (Tetum)
  partials/navbar.html  top bar + navbar sticky + hili lian
  partials/footer.html
  partials/case_modal.html
  partials/emblem.html  simbolu SVG interativu
static/
  css/rbr-custom.css    tema tomak (tokens iha :root)
  js/rbr.js             simbolu interativu, filtru dokumentu
  img/logo-rbr.svg      logo (ida-ne'e interpretasaun — troka ho ofisiál)
locale/tet/             katálogu Tetum (mamuk) para Django rekoñese "tet"
```

## Atu troka / kompleta

- **Logo ofisiál:** troka `static/img/logo-rbr.svg` (no `templates/partials/emblem.html` se hakarak simbolu interativu tuir desenhu ofisiál). Rai ho naran hanesan ka atualiza `{% static %}` iha navbar/footer/base.
- **Tradusaun PT / ID / EN:** butaun lian funsiona ona (cookie `django_language`). Atu konteúdu muda, falun testu ho `{% translate %}` no halo `makemessages` / `compilemessages`.
- **Email kazu:** define `RBR_CASE_EMAIL` no `DJANGO_EMAIL_BACKEND` (SMTP) iha produsaun.

## Produsaun (variavel ambiente)

`DJANGO_SECRET_KEY`, `DJANGO_DEBUG=0`, `DJANGO_ALLOWED_HOSTS`, `DJANGO_CSRF_TRUSTED_ORIGINS`, `RBR_CASE_EMAIL`, `DJANGO_EMAIL_BACKEND`, `DJANGO_DEFAULT_FROM_EMAIL`. Hala'o `python manage.py collectstatic`.
