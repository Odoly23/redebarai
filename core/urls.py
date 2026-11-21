from django.urls import path

from . import views

app_name = "core"

urlpatterns = [
    path("", views.home, name="home"),
    path("kona-ba-ami/", views.about, name="about"),
    path("parseiru-no-doador/", views.partners, name="partners"),
    path("galeria/", views.gallery, name="gallery"),
    path("galeria/<slug:slug>/", views.album, name="album"),
    path("dokumentus/", views.documents, name="documents"),
    path("notisia/", views.news_list, name="news"),
    path("notisia/<slug:slug>/", views.news_detail, name="news_detail"),
    path("kontaktu/", views.contact, name="contact"),
]
