from django.contrib import admin
from .models import Event, RSVP

@admin.register(Event)
class EventAdmin(admin.ModelAdmin):
    list_display = ["title", "starts_at", "capacity", "published"]
    list_filter = ["published"]

@admin.register(RSVP)
class RSVPAdmin(admin.ModelAdmin):
    list_display = ["event", "name", "email", "created_at"]
    list_filter = ["event"]
    readonly_fields = ["event", "name", "email", "created_at"]

    def has_add_permission(self, request):
        return False
