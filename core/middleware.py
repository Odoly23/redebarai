from django.conf import settings
from django.utils import translation


class CookieLocaleMiddleware:
    """
    Hili lian husi cookie (django_language) de'it.

    LocaleMiddleware Django nian uza mós Accept-Language husi browser; maibé
    vizitante barak iha Timor-Leste uza telefone ho lian Inglés ka Indonézia,
    no ami hakarak Tetum mak default to'o sira hili lian seluk.
    """

    def __init__(self, get_response):
        self.get_response = get_response
        self.supported = {code for code, _ in settings.LANGUAGES}

    def __call__(self, request):
        lang = request.COOKIES.get(settings.LANGUAGE_COOKIE_NAME)
        if lang not in self.supported:
            lang = settings.LANGUAGE_CODE
        translation.activate(lang)
        request.LANGUAGE_CODE = lang
        response = self.get_response(request)
        response.headers.setdefault("Content-Language", lang)
        return response


class SecurityHeadersMiddleware:
    """
    Header seguransa ne'ebé Django la tau rasik:
      * Permissions-Policy — hamate kámara, mikrofone, lokalizasaun, pagamentu, nst.
      * CSP espesiál ba /admin/ (admin Django uza style inline balun).
    Tenke iha MIDDLEWARE *depois* ContentSecurityPolicyMiddleware (process_response la'o uluk).
    """

    PERMISSIONS = ("camera=(), microphone=(), geolocation=(), payment=(), usb=(), magnetometer=(), "
                   "gyroscope=(), accelerometer=(), browsing-topics=()")

    def __init__(self, get_response):
        self.get_response = get_response

    def __call__(self, request):
        response = self.get_response(request)
        response.headers.setdefault("Permissions-Policy", self.PERMISSIONS)
        admin_prefix = "/" + getattr(settings, "ADMIN_URL", "admin/")
        if request.path.startswith(admin_prefix) and getattr(settings, "SECURE_CSP_ADMIN", None):
            response._csp_config = settings.SECURE_CSP_ADMIN
        return response


class AdminLoginThrottleMiddleware:
    """
    Proteje login admin kontra brute-force: depois falla `ADMIN_LOGIN_MAX_FAILS` husi IP ida,
    bloku `ADMIN_LOGIN_LOCK_SECONDS`. Kontador aumenta iha sinál user_login_failed (core/signals.py).
    """

    def __init__(self, get_response):
        self.get_response = get_response

    def __call__(self, request):
        from django.http import HttpResponse

        from .signals import is_locked

        login_path = "/" + getattr(settings, "ADMIN_URL", "admin/") + "login/"
        if request.method == "POST" and request.path == login_path and is_locked(request):
            return HttpResponse(
                "Tentativa barak liu. Koko fali iha minutu 15. / Too many attempts, try again in 15 minutes.",
                status=429, content_type="text/plain; charset=utf-8",
            )
        return self.get_response(request)
