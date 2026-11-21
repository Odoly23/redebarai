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
