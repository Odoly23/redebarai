"""
Django settings for the Rede ba Rai website (redebarai.org).

Compatible with Django 5.2 LTS and Django 6.x.
Secrets and host settings are read from environment variables so the same
file works in development and on the production server.
"""

import os
import sys
from pathlib import Path

import django.conf.locale

TESTING = len(sys.argv) > 1 and sys.argv[1] == "test"
from django.core.exceptions import ImproperlyConfigured

BASE_DIR = Path(__file__).resolve().parent.parent


def _load_env(path):
    """Lee fail .env simples (XAVE=valor). Variavel ambiente servidór nian manán."""
    if not path.is_file():
        return
    for line in path.read_text(encoding="utf-8").splitlines():
        line = line.strip()
        if line and not line.startswith("#") and "=" in line:
            key, value = line.split("=", 1)
            os.environ.setdefault(key.strip(), value.strip().strip('"').strip("'"))


_load_env(BASE_DIR / ".env")

DEBUG = os.environ.get("DJANGO_DEBUG", "0") == "1"
SECRET_KEY = os.environ.get("DJANGO_SECRET_KEY", "")
if not SECRET_KEY:
    if not DEBUG:
        raise ImproperlyConfigured("Define DJANGO_SECRET_KEY iha .env ka ambiente servidór (haree .env.example).")
    SECRET_KEY = "dev-only-insecure-key-rede-ba-rai"
ALLOWED_HOSTS = [
    h.strip()
    for h in os.environ.get(
        "DJANGO_ALLOWED_HOSTS", "localhost,127.0.0.1,redebarai.org,www.redebarai.org"
    ).split(",")
    if h.strip()
]
CSRF_TRUSTED_ORIGINS = [
    o.strip()
    for o in os.environ.get(
        "DJANGO_CSRF_TRUSTED_ORIGINS", "https://redebarai.org,https://www.redebarai.org"
    ).split(",")
    if o.strip()
]

INSTALLED_APPS = [
    "django.contrib.admin",
    "django.contrib.sitemaps",
    "django.contrib.auth",
    "django.contrib.contenttypes",
    "django.contrib.sessions",
    "django.contrib.messages",
    "django.contrib.staticfiles",
    "core",
]

MIDDLEWARE = [
    "django.middleware.security.SecurityMiddleware",
    "whitenoise.middleware.WhiteNoiseMiddleware",  # serve static iha produsaun (cPanel/gunicorn)
    "django.middleware.gzip.GZipMiddleware",  # kompresa HTML (token CSRF Django mascarado → seguru kontra BREACH)
    "django.middleware.http.ConditionalGetMiddleware",  # ETag / 304
    "django.middleware.csp.ContentSecurityPolicyMiddleware",  # CSP bawaan Django 6
    "core.middleware.SecurityHeadersMiddleware",
    "core.middleware.AdminLoginThrottleMiddleware",
    "django.contrib.sessions.middleware.SessionMiddleware",
    "core.middleware.CookieLocaleMiddleware",
    "django.middleware.common.CommonMiddleware",
    "django.middleware.csrf.CsrfViewMiddleware",
    "django.contrib.auth.middleware.AuthenticationMiddleware",
    "django.contrib.messages.middleware.MessageMiddleware",
    "django.middleware.clickjacking.XFrameOptionsMiddleware",
]

ROOT_URLCONF = "config.urls"

TEMPLATES = [
    {
        "BACKEND": "django.template.backends.django.DjangoTemplates",
        "DIRS": [BASE_DIR / "templates"],
        "APP_DIRS": True,
        "OPTIONS": {
            "context_processors": [
                "django.template.context_processors.request",
                "django.template.context_processors.i18n",
                "django.contrib.auth.context_processors.auth",
                "django.contrib.messages.context_processors.messages",
                "django.template.context_processors.csp",
                "core.context_processors.site_info",
            ],
        },
    },
]

WSGI_APPLICATION = "config.wsgi.application"

# Database: SQLite ba dezenvolvimentu; MySQL/MariaDB ba servidór (DJANGO_DB_ENGINE=mysql).
if os.environ.get("DJANGO_DB_ENGINE", "sqlite") == "mysql":
    DATABASES = {
        "default": {
            "ENGINE": "django.db.backends.mysql",
            "NAME": os.environ.get("DJANGO_DB_NAME", "redebarai"),
            "USER": os.environ.get("DJANGO_DB_USER", "redebarai"),
            "PASSWORD": os.environ.get("DJANGO_DB_PASSWORD", ""),
            "HOST": os.environ.get("DJANGO_DB_HOST", "127.0.0.1"),
            "PORT": os.environ.get("DJANGO_DB_PORT", "3306"),
            "OPTIONS": {"charset": "utf8mb4", "init_command": "SET sql_mode='STRICT_TRANS_TABLES'"},
            "CONN_MAX_AGE": 60,
        }
    }
else:
    DATABASES = {
        "default": {
            "ENGINE": "django.db.backends.sqlite3",
            "NAME": BASE_DIR / "db.sqlite3",
        }
    }

AUTH_PASSWORD_VALIDATORS = [
    {"NAME": "django.contrib.auth.password_validation.UserAttributeSimilarityValidator"},
    {"NAME": "django.contrib.auth.password_validation.MinimumLengthValidator", "OPTIONS": {"min_length": 12}},
    {"NAME": "django.contrib.auth.password_validation.CommonPasswordValidator"},
    {"NAME": "django.contrib.auth.password_validation.NumericPasswordValidator"},
]

# --- Internationalisation -------------------------------------------------
# Django does not ship locale info for Tetum, so register it here.
django.conf.locale.LANG_INFO.setdefault(
    "tet",
    {"bidi": False, "code": "tet", "name": "Tetum", "name_local": "Tetun"},
)

LANGUAGE_CODE = "tet"
LANGUAGES = [
    ("tet", "Tetum"),
    ("pt", "Português"),
    ("id", "Bahasa Indonesia"),
    ("en", "English"),
]
LOCALE_PATHS = [BASE_DIR / "locale"]
TIME_ZONE = "Asia/Dili"
USE_I18N = True
USE_TZ = True

# --- Static & media -------------------------------------------------------
STATIC_URL = "static/"
STATICFILES_DIRS = [BASE_DIR / "static"]
STATIC_ROOT = BASE_DIR / "staticfiles"
MEDIA_URL = "media/"
MEDIA_ROOT = BASE_DIR / "media"
# 1 = Django serve /media/ (se web server la halo). Di'ak liu: nginx/Apache serve folder media/ diretamente.
SERVE_MEDIA = os.environ.get("DJANGO_SERVE_MEDIA", "0") == "1"

STORAGES = {
    "default": {"BACKEND": "django.core.files.storage.FileSystemStorage"},
    "staticfiles": {
        "BACKEND": "django.contrib.staticfiles.storage.StaticFilesStorage" if (DEBUG or TESTING)
        else "whitenoise.storage.CompressedManifestStaticFilesStorage",
    },
}
# Upload: foto ≤ 10 MB, PDF ≤ 25 MB (limite servidór web mós tenke hanesan ka boot liu).
DATA_UPLOAD_MAX_MEMORY_SIZE = 10 * 1024 * 1024
FILE_UPLOAD_PERMISSIONS = 0o644

DEFAULT_AUTO_FIELD = "django.db.models.BigAutoField"

# Where contact-form messages are e-mailed. Console backend in dev.
RBR_CONTACT_EMAIL = os.environ.get("RBR_CONTACT_EMAIL", "info@redebarai.org")
# Pengaduan kazu husi modal "Hato'o Kazu" → Koordenadór Kazu.
RBR_CASE_EMAIL = os.environ.get("RBR_CASE_EMAIL", "ameuredebarai@gmail.com")
EMAIL_BACKEND = os.environ.get(
    "DJANGO_EMAIL_BACKEND", "django.core.mail.backends.console.EmailBackend"
)
DEFAULT_FROM_EMAIL = os.environ.get("DJANGO_DEFAULT_FROM_EMAIL", "website@redebarai.org")


# --- Seguransa (proteksaun bawaan Django) ----------------------------------
from django.utils.csp import CSP  # noqa: E402

ADMIN_URL = os.environ.get("DJANGO_ADMIN_URL", "admin/").strip("/") + "/"
ADMIN_LOGIN_MAX_FAILS = 5
ADMIN_LOGIN_LOCK_SECONDS = 15 * 60
USE_X_FORWARDED_FOR = os.environ.get("DJANGO_BEHIND_PROXY", "0") == "1"

# Content-Security-Policy: script de'it husi servidór rasik + nonce; la iha CDN, la iha inline.
_IMG_EXTRA = [h for h in os.environ.get("DJANGO_CSP_IMG_HOSTS", "https://redebarai.org").split(",") if h]
SECURE_CSP = {
    "default-src": [CSP.SELF],
    "script-src": [CSP.SELF, CSP.NONCE],
    "style-src": [CSP.SELF, CSP.NONCE],
    "img-src": [CSP.SELF, "data:", *_IMG_EXTRA],
    "font-src": [CSP.SELF],
    "connect-src": [CSP.SELF],
    "frame-src": ["https://www.google.com", "https://maps.google.com", "https://www.openstreetmap.org",
                  "https://www.facebook.com"],
    "form-action": [CSP.SELF],
    "frame-ancestors": [CSP.NONE],
    "base-uri": [CSP.SELF],
    "object-src": [CSP.NONE],
}
# Admin Django uza style inline balun → CSP espesiál de'it ba /admin/.
SECURE_CSP_ADMIN = {**SECURE_CSP, "style-src": [CSP.SELF, CSP.UNSAFE_INLINE], "img-src": [CSP.SELF, "data:", *_IMG_EXTRA]}
SECURE_CROSS_ORIGIN_OPENER_POLICY = "same-origin"

# Password admin: Argon2 (forte liu), PBKDF2 hanesan reserva.
PASSWORD_HASHERS = [
    "django.contrib.auth.hashers.Argon2PasswordHasher",
    "django.contrib.auth.hashers.PBKDF2PasswordHasher",
    "django.contrib.auth.hashers.PBKDF2SHA1PasswordHasher",
    "django.contrib.auth.hashers.ScryptPasswordHasher",
]
SESSION_COOKIE_AGE = 8 * 60 * 60  # sesaun admin 8 oras
SESSION_COOKIE_SAMESITE = "Lax"
CSRF_COOKIE_SAMESITE = "Lax"
CSRF_COOKIE_HTTPONLY = True

# --- Seguransa produsaun --------------------------------------------------
SECURE_CONTENT_TYPE_NOSNIFF = True
SECURE_REFERRER_POLICY = "strict-origin-when-cross-origin"
X_FRAME_OPTIONS = "DENY"
SESSION_COOKIE_HTTPONLY = True
if not DEBUG:
    # Servidór iha kotuk proxy (nginx / cPanel) ne'ebé haruka X-Forwarded-Proto.
    SECURE_PROXY_SSL_HEADER = ("HTTP_X_FORWARDED_PROTO", "https")
    # Saat `manage.py test`: klien tes uza HTTP → la redirect (produsaun la afeta).
    SECURE_SSL_REDIRECT = os.environ.get("DJANGO_SSL_REDIRECT", "1") == "1" and not TESTING
    SESSION_COOKIE_SECURE = True
    CSRF_COOKIE_SECURE = True
    SECURE_HSTS_SECONDS = int(os.environ.get("DJANGO_HSTS_SECONDS", "31536000"))
    SECURE_HSTS_INCLUDE_SUBDOMAINS = os.environ.get("DJANGO_HSTS_SUBDOMAINS", "0") == "1"
    SECURE_HSTS_PRELOAD = False
    if SECURE_SSL_REDIRECT:
        SECURE_CSP["upgrade-insecure-requests"] = True
        SECURE_CSP_ADMIN["upgrade-insecure-requests"] = True
    # HSTS subdomínio/preload la ativa automátiku: subdomínio hosting (mail., cpanel.) bele seidauk HTTPS.
    SILENCED_SYSTEM_CHECKS = ["security.W005", "security.W021"]

ADMINS = [("Rede ba Rai", a) for a in os.environ.get("DJANGO_ADMINS", "").split(",") if a]
SERVER_EMAIL = DEFAULT_FROM_EMAIL
EMAIL_HOST = os.environ.get("DJANGO_EMAIL_HOST", "localhost")
EMAIL_PORT = int(os.environ.get("DJANGO_EMAIL_PORT", "587"))
EMAIL_HOST_USER = os.environ.get("DJANGO_EMAIL_USER", "")
EMAIL_HOST_PASSWORD = os.environ.get("DJANGO_EMAIL_PASSWORD", "")
EMAIL_USE_TLS = os.environ.get("DJANGO_EMAIL_TLS", "1") == "1"

LOGGING = {
    "version": 1,
    "disable_existing_loggers": False,
    "handlers": {"console": {"class": "logging.StreamHandler"}},
    "root": {"handlers": ["console"], "level": "WARNING"},
}
