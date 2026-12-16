from django.urls import path
from django.views.generic import RedirectView

from . import views

app_name = "core"

urlpatterns = [
    path("", views.home, name="home"),
    path("hato-o-kazu/", views.case_report, name="case_report"),
    path("atividade/", views.activities, name="activities"),
    path("atividade/<slug:slug>/", views.activity, name="activity"),
    path("publikasaun/", views.documents, name="documents"),
    path("notisia/", views.news_list, name="news"),
    path("notisia/<slug:slug>/", views.news_detail, name="news_detail"),
    path("parseiru-no-doador/", views.partners, name="partners"),
    path("kontaktu/", views.contact, name="contact"),
    path("newsletter/", views.newsletter, name="newsletter"),
    # URL uluk (versaun anterior) → redirect
    path("kona-ba-ami/", RedirectView.as_view(url="/#kona-ba-ami", permanent=True)),
    path("galeria/", RedirectView.as_view(pattern_name="core:activities", permanent=True)),
    path("dokumentus/", RedirectView.as_view(pattern_name="core:documents", permanent=True)),
]
