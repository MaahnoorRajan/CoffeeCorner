from django import forms
from django.conf import settings
from django.contrib import messages
from django.db import transaction
from django.shortcuts import get_object_or_404, redirect, render
from django.utils import timezone
from django.views.decorators.http import require_GET, require_http_methods
from .models import Event, RSVP

class Signup(forms.Form):
    name = forms.CharField(max_length=80)
    email = forms.EmailField(max_length=254)

@require_GET
def catalog(request):
    upcoming = Event.objects.filter(published=True, starts_at__gt=timezone.now())
    return render(request, "events/catalog.html", {"events": upcoming, "home": settings.PHP_HOME})

@require_http_methods(["GET", "POST"])
def detail(request, pk):
    form = Signup(request.POST if request.method == "POST" else None)
    with transaction.atomic():
        events = Event.objects.filter(published=True)
        if request.method == "POST":
            # Serialize signups for this event so the final seat is allocated only once.
            events = events.select_for_update()
        event = get_object_or_404(events, pk=pk, starts_at__gt=timezone.now())
        remaining = max(0, event.capacity - event.reservations.count())
        if request.method == "POST" and form.is_valid():
            email = form.cleaned_data["email"].lower()
            if event.reservations.filter(email=email).exists():
                form.add_error("email", "This email already has a place at this event.")
            elif not remaining:
                form.add_error(None, "This event is full.")
            else:
                RSVP.objects.create(event=event, name=form.cleaned_data["name"], email=email)
                messages.success(request, "Your place is reserved.")
                return redirect("event", pk=pk)
    return render(request, "events/detail.html", {"event": event, "remaining": remaining,
        "form": form, "home": settings.PHP_HOME})
