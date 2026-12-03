import json
import os
from pathlib import Path

BASE = Path(__file__).resolve().parent.parent
local = Path(os.environ.get("CAFE_EVENTS_CONFIG", BASE / "config" / "events.local.json"))
config = json.loads(local.read_text(encoding="utf-8-sig")) if local.exists() else {}

def setting(key, default=None):
    return os.environ.get(key, config.get(key, default))

SECRET_KEY = setting("CAFE_SECRET_KEY")
DEBUG = False
ALLOWED_HOSTS = ["localhost", "127.0.0.1"]
ROOT_URLCONF = "cafe.urls"
INSTALLED_APPS = [
    "django.contrib.admin", "django.contrib.auth", "django.contrib.contenttypes",
    "django.contrib.sessions", "django.contrib.messages", "django.contrib.staticfiles", "events",
]
MIDDLEWARE = [
    "django.middleware.security.SecurityMiddleware", "django.contrib.sessions.middleware.SessionMiddleware",
    "django.middleware.common.CommonMiddleware", "django.middleware.csrf.CsrfViewMiddleware",
    "django.contrib.auth.middleware.AuthenticationMiddleware", "django.contrib.messages.middleware.MessageMiddleware",
    "django.middleware.clickjacking.XFrameOptionsMiddleware",
]
TEMPLATES = [{"BACKEND": "django.template.backends.django.DjangoTemplates", "APP_DIRS": True,
    "OPTIONS": {"context_processors": ["django.template.context_processors.request",
        "django.contrib.auth.context_processors.auth", "django.contrib.messages.context_processors.messages"]}}]
DATABASES = {"default": {"ENGINE":"django.db.backends.mysql", "NAME":setting("CAFE_DB_NAME","coffee_corner"),
    "USER":setting("CAFE_DB_USER","coffee_events"), "PASSWORD":setting("CAFE_DB_PASSWORD"),
    "HOST":setting("CAFE_DB_HOST","127.0.0.1"), "PORT":setting("CAFE_DB_PORT","3306"),
    "OPTIONS":{"charset":"utf8mb4"}}}
TIME_ZONE = "Asia/Bishkek"
USE_TZ = True
STATIC_URL = "/static/"
SESSION_COOKIE_NAME = "coffee_events_session"
CSRF_COOKIE_NAME = "coffee_events_csrf"
DEFAULT_AUTO_FIELD = "django.db.models.BigAutoField"
PHP_HOME = setting("CAFE_PHP_HOME", "http://127.0.0.1:18764")
