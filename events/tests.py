from datetime import timedelta
from django.test import TestCase, Client
from django.urls import reverse
from django.utils import timezone
from .models import Event

class EventWorkflow(TestCase):
    def setUp(self):
        self.event = Event.objects.create(title="Latte art", description="Practice pouring.",
            starts_at=timezone.now()+timedelta(days=2), capacity=2, published=True)
        self.url = reverse("event", args=[self.event.pk])
        self.person = {"name":"Sam", "email":"sam@example.test"}

    def test_signup_and_limits(self):
        self.assertContains(self.client.get("/"), "Latte art")
        self.assertContains(self.client.post(self.url,self.person,follow=True), "Your place is reserved.")
        self.assertContains(self.client.post(self.url,{**self.person,"email":"SAM@example.test"}), "already has a place")
        self.client.post(self.url,{**self.person,"email":"two@example.test"})
        self.assertContains(self.client.post(self.url,{**self.person,"email":"three@example.test"}), "event is full")
        self.assertEqual(self.event.reservations.count(),2)

    def test_visibility(self):
        for change in [{"published":False},{"published":True,"starts_at":timezone.now()-timedelta(days=1)}]:
            Event.objects.filter(pk=self.event.pk).update(**change)
            self.assertNotContains(self.client.get("/"),"Latte art")
            self.assertEqual(self.client.post(self.url,self.person).status_code,404)

    def test_validation_and_admin(self):
        self.assertEqual(Client(enforce_csrf_checks=True).post(self.url,self.person).status_code,403)
        self.client.post(self.url,{**self.person,"email":"invalid"})
        self.assertEqual(self.event.reservations.count(),0)
        self.assertEqual(self.client.get("/admin/").status_code,302)
