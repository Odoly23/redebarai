# Rede ba Rai — Land Network Timor-Leste (redebarai.org)

Portál informasaun & advokasia ofisiál Rede ba Rai. **Mobile-first**, **HTML5**, CSS3, Vanilla JS,
**Bootstrap 5.3.9** (versaun estável foun liu), Bootstrap Icons 1.13.2, animasaun scroll (atributu AOS),
**Django 6.0 / 6.1** (Python 3.12+). Asset hotu iha servidór rasik — la iha CDN.

**Lighthouse (lokál, mode produsaun):** desktop 100/100/100/100 · ponsel 97–100 performance, 100 acessibilidade,
100 best practices, 100 SEO (variasaun ki'ik tuir CPU servidór).
Dezeñu v3 (Dezembru 2026) hanesan tema WordPress v2 iha `wordpress-theme/`.

## Hahú

```bash
python -m venv .venv && source .venv/bin/activate
pip install -r requirements.txt
echo "DJANGO_DEBUG=1" > .env          # dezenvolvimentu de'it
python manage.py migrate
python manage.py createsuperuser
python manage.py runserver
```

Website: http://127.0.0.1:8000 · Admin: http://127.0.0.1:8000/admin · Testu: `python manage.py test`

## Uma pájina (`templates/home.html`)

| # | Seksaun | Âncora |
|---|---------|--------|
| 1 | Hero: **slider foto asli** (maks. 5: Slide hero admin → foto perfil → foto atividade/notísia), legenda + link, seta + pontu | `#uma` |
| 2 | Faixa estatístika: 24+, 13, 180+, 2001 (count-up) | `#estatistika` |
| 3 | Kona-ba ami: foto + badge 2001, vizaun, misaun, pilar 3, valor 9 | `#kona-ba-ami` |
| 4 | Programa: kartaun foto 5 + kartaun "Hamutuk ho Ami" | `#programa` |
| 5 | Membru: filtru munisípiu + área fokus, kategoria 3, Ekipa Tau Matan | `#membru` |
| 6 | Notísia: Atividade + Notísia, buska + filtru kategoria, kartaun boot | `#notisia` |
| 7 | Publikasaun: Lei N.º 13/2017 + dokumentu (filtru) | `#publikasaun` |
| 8 | Parseiru & doadór: karrosel logo animadu + grade tuir tipu | `#parseiru` |
| 9 | Istória impaktu (atividade + sitasaun) | `#istoria` |
| 10 | Sekretariadu 5 | `#sekretariadu` |
| 11 | Kontaktu: formuláriu, info, newsletter, mapa Google (Fundasaun Haburas) | `#kontaktu` |

Ponsel: menu **Offcanvas** no **bottom bar** (`d-md-none fixed-bottom`): Uma · Notísia · Publikasaun · Hato'o Kazu.
Header mihis bainhira scroll; butaun "fila ba leten". Animasaun: AOS + CSS (respeita `prefers-reduced-motion`).

## Estrutura folder

```
redebarai/
├── manage.py
├── requirements.txt
├── README.md
├── config/                      # projetu Django
│   ├── settings.py              # lian TET/ID/PT/EN, static, media, email
│   ├── urls.py                  # admin/, i18n/, core
│   ├── asgi.py · wsgi.py
├── core/                        # app prinsipál
│   ├── models.py                # SiteProfile, HeroSlide, Activity, ActivityPhoto, Member, Partner,
│   │                            # Document, NewsPost, ContactMessage, CaseReport, NewsletterSubscriber
│   ├── views.py                 # home, atividade, publikasaun, notísia, parseiru, kontaktu, newsletter, kazu
│   ├── urls.py · forms.py · admin.py
│   ├── content.py               # testu fiksu: valor, programa, área programa, sekretariadu, Lei 13/2017
│   ├── context_processors.py    # `site` + `rbr` iha template hotu
│   ├── middleware.py            # lian husi cookie (Tetum default)
│   ├── tests.py
│   └── migrations/ 0001 … 0004_v3_design.py
├── templates/
│   ├── base.html                # HTML5, Bootstrap 5.3.9 + Icons + AOS (CDN ho SRI), meta SEO/OG
│   ├── home.html                # uma pájina (seksaun 11)
│   ├── pages/                   # activities, activity_detail, documents, news_list, news_detail,
│   │                            # partners, contact
│   └── partials/                # navbar, footer, bottom_bar, case_modal, lightbox, dcard, doc_card,
│                                # activity_card, page_header, pagination, share, land_law, …
├── static/
│   ├── css/rbr-custom.css       # baze (tokens, komponente)
│   ├── css/rbr-v2.css           # dezeñu v3: header, hero, kartaun, logo, mapa, animasaun
│   ├── js/rbr-app.js            # i18n 4 lian, filtru, buska, count-up, lightbox, header, to-top
│   └── img/                     # logo-rbr*.png, apple-touch-icon.png, placeholder-1…8.svg
├── locale/tet/LC_MESSAGES/
├── media/                       # upload (foto, logo, PDF) — la iha git
└── wordpress-theme/rede-ba-rai/ # tema WordPress ho dezeñu hanesan
```

## Lian 4 (TET default | ID | PT | EN)

`static/js/rbr-app.js` troka testu `[data-i18n]` iha tempu reál (la reload), rai iha `localStorage`
no mós cookie `django_language` (prontu ba `{% trans %}`). Testu Tetum mai husi template; diksionáriu
ID/PT/EN iha `DICT` iha leten JS. Konteúdu husi admin (títulu atividade, dokumentu…) la tradús.

## Admin — atu kompleta

- **Perfil instituisaun:** enderesu, **Google Maps embed** (default: Haburas Foundation), WhatsApp,
  Facebook/YouTube/Instagram, **foto hero**, **foto Kona-ba Ami**, istória impaktu + sitasaun.
- **Atividade:** upload foto 5 (foto orden 0 = foto boot). Bainhira mamuk, atividade *Ezemplu* mak mosu.
- **Membru:** naran, sigla, kategoria, munisípiu, fokus (kazu / lei / edukasaun / feto / agrikultura / ambiente), logo.
- **Parseiru no doadór:** naran, tipu (Doadór / Parseiru / Rede), **logo** (PNG transparente ~400×160), website.
- **Newsletter:** lista email subskritór.
- **Dokumentu:** kategoria + lian (`TET, PT, EN`) + PDF.
- **Pengaduan kazu:** simu husi modal; email ba `RBR_CASE_EMAIL`.

## Importa notísia husi WordPress uluk

```bash
# 1. Importa dump phpMyAdmin (.sql) ba MySQL/MariaDB
mysql -u root -p -e "CREATE DATABASE rederai_rederai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p rederai_rederai < rederai_rederai.sql
# 2. Haree uluk (la rai buat ida), depois importa
pip install pymysql nh3
WP_DB_PASSWORD=... python manage.py import_wordpress --db rederai_rederai --user root --dry-run
WP_DB_PASSWORD=... python manage.py import_wordpress --db rederai_rederai --user root \
    --uploads /dalan/ba/wp-content/uploads     # opsionál: kopia imajen ba media/wp/
```

Importer lee de'it postajen publika; la foti users, komentáriu ka opsaun. Postajen spam (konta hacker,
liafuan kazinu/aposta), blok HTML subar no duplikadu la tama. HTML hamoos ho `nh3` (la iha script/iframe/style).
Bele hala'o dala barak (atualiza tuir `wp_id`). Se la iha `--uploads`, imajen uza link `https://redebarai.org/wp-content/uploads/…`.

**Foto asli ba servidór:** depois import, hala'o `python manage.py download_wp_images` (servidór presiza internet).
Foto sira rai iha `media/wp/` no link iha notísia troka automátiku. Kada fail verifika ho Pillow
(JPEG/PNG/GIF/WEBP, maks. 10 MB); fail PHP/HTML ne'ebé subar ho naran .jpg la rai.

## Database MySQL/MariaDB (servidór)

```bash
pip install mysqlclient
export DJANGO_DB_ENGINE=mysql DJANGO_DB_NAME=redebarai DJANGO_DB_USER=redebarai DJANGO_DB_PASSWORD=... DJANGO_DB_HOST=localhost
python manage.py migrate
```
Database tenke `utf8mb4`. Se la define `DJANGO_DB_ENGINE`, Django uza SQLite (`db.sqlite3`).

## Seguransa (proteksaun bawaan Django + ekstra)

| Proteksaun | Oinsá |
|---|---|
| Content-Security-Policy | `ContentSecurityPolicyMiddleware` Django 6 + nonce; la iha script/style inline sein nonce, la iha CDN |
| HTTPS, HSTS 1 tinan, cookie `Secure`/`HttpOnly`/`SameSite` | `SecurityMiddleware` bainhira `DJANGO_DEBUG=0` |
| Clickjacking / COOP / nosniff / Referrer | `X-Frame-Options: DENY`, `frame-ancestors 'none'`, `Cross-Origin-Opener-Policy`, `nosniff` |
| Permissions-Policy | kámara, mikrofone, lokalizasaun, pagamentu, nst. hamate (`core.middleware`) |
| Password admin | Argon2 + validasaun (minimu 12 karakter, la komún) |
| Brute-force login admin | bloku 15 min depois falla 5 (`AdminLoginThrottleMiddleware`) |
| Dalan admin | troka ho `DJANGO_ADMIN_URL` (la hakerek iha robots.txt) |
| CSRF, XSS, SQL injection | proteksaun Django (template auto-escape, ORM, token CSRF); HTML notísia hamoos ho `nh3` |
| Formuláriu públiku | honeypot + limite 3/oras kada IP |
| Upload / foto WordPress | Pillow verifika imajen loos; fail PHP subar rejeita |

## Performance

- CSS ida de'it (Bootstrap purge + ikon subset + tema), **inline ho nonce** (la iha pedidu ekstra); CSS ki'ik ba uma pájina.
- Font Latin subset (Plus Jakarta Sans 24 KB, Open Sans 43 KB), ikon subset 5 KB.
- Bootstrap JS karrega de'it bainhira vizitante toke/klik (menu, modal, lightbox); slider hero no animasaun scroll
  ho JS rasik (IntersectionObserver, la iha forced reflow).
- Foto: WebP automátiku 480/720/960/1600 px (`srcset`), slide hero tuir mai karrega bainhira presiza.
- Mapa Google karrega de'it bainhira klik (la iha cookie terseiru). GZip + ETag; WhiteNoise (brotli, cache naruk).

Bainhira muda CSS/template (klase foun) ka ikon: `python tools/build_assets.py` (presiza Node/npx + `pip install fonttools brotli`).
Rezultadu (`static/css/*.min.css`, `static/fonts/`, `static/vendor/`) tama iha git — servidór la presiza Node.

## Deploy (produsaun)

1. Kopia `.env.example` → `.env`, prenche `DJANGO_SECRET_KEY` (`python -c "import secrets;print(secrets.token_urlsafe(50))"`),
   database MySQL, email SMTP. `DJANGO_DEBUG=0`.
2. Python **3.12+**. `pip install -r requirements.txt mysqlclient`
3. `python manage.py migrate && python manage.py collectstatic --noinput && python manage.py createsuperuser`
4. `python manage.py check --deploy` (tenke la iha erru).

**cPanel ("Setup Python App")**: Application root = folder projetu, startup file `passenger_wsgi.py`,
entry point `application`. Variavel ambiente husi `.env.example`. Folder `media/` tenke serve husi
`public_html/media` (symlink) ka subdomínio. Static serve husi WhiteNoise (la presiza konfigura).

**VPS**: `deploy/redebarai.service` (gunicorn + systemd) no `deploy/nginx-redebarai.conf` (HTTPS, /media/).

Seguransa ativu bainhira `DJANGO_DEBUG=0`: redirect HTTPS, HSTS 1 tinan, cookie seguru, `X-Frame-Options: DENY`,
nosniff, referrer policy, limite formuláriu públiku, pájina 404/500, `robots.txt` no `sitemap.xml`.

## Produsaun

`DJANGO_SECRET_KEY`, `DJANGO_DEBUG=0`, `DJANGO_ALLOWED_HOSTS`, `DJANGO_CSRF_TRUSTED_ORIGINS`,
`RBR_CASE_EMAIL`, `RBR_CONTACT_EMAIL`, `DJANGO_EMAIL_BACKEND`, `DJANGO_DEFAULT_FROM_EMAIL`, depois `collectstatic`.
