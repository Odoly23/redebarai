from django.urls import path

from . import views

app_name = "core"

urlpatterns = [
    path("", views.home, name="home"),
    path("hato-o-kazu/", views.case_report, name="case_report"),
]
