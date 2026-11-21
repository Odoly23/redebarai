# Rede ba Rai — Land Network Timor-Leste (redebarai.org)

Portál informasaun & advokasia ofisiál Rede ba Rai. **Mobile-first**, HTML5, CSS3, Vanilla JS,
**Bootstrap 5.3.9**, **AOS 2.3.1**, template **Django 5.2 LTS / 6.1**.

## Hahú

```bash
python -m venv .venv && source .venv/bin/activate
pip install -r requirements.txt
python manage.py migrate
python manage.py createsuperuser
python manage.py runserver
```

Website: http://127.0.0.1:8000 · Admin: http://127.0.0.1:8000/admin · Testu: `python manage.py test`

## Uma pájina (`templates/home.html`)

| # | Seksaun | Âncora |
|---|---------|--------|
| 1 | Hero (vizaun) + slogan ticker 6 + fundu foto crossfade + orbit munisípiu 13 | `#uma` |
| 2 | Stats: 24 membru, 13 munisípiu, 180+ kazu, 2001 (count-up) | — |
| 3 | Kona-ba ami: simbolu Ai-to'os interativu, vizaun, misaun, valor 9 | `#kona-ba-ami` |
| 4 | Programa prioridade 3 + koordenadór + organizasaun | `#programa` |
| 5 | Diretóriu membru (filtru fokus & munisípiu), kategoria 3, kuota, Ekipa Tau Matan | `#membru` |
| 6 | Atividade: kolajen foto 5, lightbox swipe `1 / 5`, fahe FB/WA/kopia link, média sosiál | `#atividade` |
| 7 | Publikasaun PDF (filtru, lian TET/PT/EN) + Lei N.º 13/2017 | `#publikasaun` |
| 8 | Sekretariadu 5 + sentru pengaduan (modal "Hato'o Kazu", WhatsApp, mapa) | `#sekretariadu` |

Ponsel: menu **Offcanvas** (`offcanvas-end`, butaun ≥48px) no **bottom action bar** (`d-md-none fixed-bottom`):
Uma · Atividade · Publikasaun · Hato'o Kazu.

## Estrutura

```
templates/base.html               CDN Bootstrap/Icons/AOS (SRI), meta SEO/OG, fallback AOS
templates/partials/navbar.html    top bar + header sticky + lian 4 + offcanvas
templates/partials/footer.html
templates/partials/               bottom_bar, case_modal, lightbox, activity_card, share,
                                  social_hub, doc_card, land_law, focus_pill, page_header…
templates/pages/                  activities, activity_detail, documents, news_*, partners, contact
static/css/rbr-custom.css         tema mobile-first (tokens iha :root)
static/js/rbr-app.js              i18n 4 lian, AOS, lightbox, filtru, count-up, share, embed
core/models.py                    SiteProfile, HeroSlide, Activity(+ActivityPhoto), Member, Partner,
                                  Document, NewsPost, CaseReport, ContactMessage
core/content.py                   konteúdu fiksu (valor, programa, sekretariadu, Lei 13/2017) + ezemplu
```

## Lian 4 (TET default | ID | PT | EN)

`static/js/rbr-app.js` troka testu `[data-i18n]` iha tempu reál (la reload), rai iha `localStorage`
no mós cookie `django_language` (prontu ba `{% trans %}`). Testu Tetum mai husi template; diksionáriu
ID/PT/EN iha `DICT` iha leten JS. Konteúdu husi admin (títulu atividade, dokumentu…) la tradús.

## Admin — atu kompleta

- **Perfil instituisaun:** enderesu, **koordenada mapa** (agora aproximadu ba Farol), WhatsApp, Facebook/YouTube/Instagram.
- **Atividade:** upload foto 5 (foto orden 0 = foto boot). Bainhira mamuk, atividade *Ezemplu* mak mosu.
- **Membru:** naran, kategoria, munisípiu, fokus (kazu / lei / edukasaun). Mamuk → lista membru husi ekipa servisu.
- **Dokumentu:** kategoria + lian (`TET, PT, EN`) + PDF.
- **Slide hero:** foto fundu hero.
- **Pengaduan kazu:** simu husi modal; email ba `RBR_CASE_EMAIL`.

## Produsaun

`DJANGO_SECRET_KEY`, `DJANGO_DEBUG=0`, `DJANGO_ALLOWED_HOSTS`, `DJANGO_CSRF_TRUSTED_ORIGINS`,
`RBR_CASE_EMAIL`, `RBR_CONTACT_EMAIL`, `DJANGO_EMAIL_BACKEND`, `DJANGO_DEFAULT_FROM_EMAIL`, depois `collectstatic`.
