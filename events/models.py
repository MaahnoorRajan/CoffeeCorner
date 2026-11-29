from django.db import models
from django.core.validators import MinValueValidator

class Event(models.Model):
    title = models.CharField(max_length=120)
    description = models.TextField()
    starts_at = models.DateTimeField()
    capacity = models.PositiveSmallIntegerField(validators=[MinValueValidator(1)])
    published = models.BooleanField(default=False)

    class Meta:
        ordering = ["starts_at", "id"]

    def __str__(self):
        return self.title


class RSVP(models.Model):
    event = models.ForeignKey(Event, related_name="reservations", on_delete=models.CASCADE)
    name = models.CharField(max_length=80)
    email = models.EmailField()
    created_at = models.DateTimeField(auto_now_add=True)

    class Meta:
        constraints = [models.UniqueConstraint(fields=["event", "email"], name="one_email_per_event")]

    def __str__(self):
        return f"{self.name} — {self.event}"
