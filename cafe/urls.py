from django.contrib import admin
from django.urls import path
from events import views

urlpatterns = [
    path("", views.catalog, name="events"),
    path("events/<int:pk>/", views.detail, name="event"),
    path("admin/", admin.site.urls),
]
