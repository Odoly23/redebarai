"""Kontador falla login admin (bloku brute-force)."""

from django.conf import settings
from django.contrib.auth.signals import user_logged_in, user_login_failed
from django.core.cache import cache
from django.dispatch import receiver


def client_ip(request):
    if request is None:
        return "?"
    # X-Forwarded-For uza de'it bainhira servidór iha kotuk proxy ne'ebé ita fiar.
    if getattr(settings, "USE_X_FORWARDED_FOR", False):
        fwd = request.META.get("HTTP_X_FORWARDED_FOR", "")
        if fwd:
            return fwd.split(",")[0].strip()
    return request.META.get("REMOTE_ADDR", "?")


def _key(request):
    return f"rbr-login-fail:{client_ip(request)}"


def is_locked(request):
    return cache.get(_key(request), 0) >= getattr(settings, "ADMIN_LOGIN_MAX_FAILS", 5)


@receiver(user_login_failed)
def _on_fail(sender, credentials=None, request=None, **kwargs):
    key = _key(request)
    cache.set(key, cache.get(key, 0) + 1, getattr(settings, "ADMIN_LOGIN_LOCK_SECONDS", 900))


@receiver(user_logged_in)
def _on_success(sender, request=None, user=None, **kwargs):
    cache.delete(_key(request))
