FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions mysqli

COPY Caddyfile /etc/caddy/Caddyfile
COPY public/ /app/public/
COPY includes/ /app/includes/
COPY config/database.example.php config/database.cloud.example.php /app/config/

ENV COFFEE_SESSION_STORE=database COFFEE_SECURE_COOKIES=1 COFFEE_DISABLE_DEMO_STAFF=1 PORT=80
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
