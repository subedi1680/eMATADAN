FROM php:8.3-apache
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'session.use_strict_mode=1\nsession.cookie_httponly=1\nsession.cookie_secure=1\nsession.cookie_samesite=Lax\n' > "$PHP_INI_DIR/conf.d/guest.ini"
COPY eMATADAN.png style.css stylevot.css result.css admin_dashboard.css addcandidate.css logout.png dp.png /var/www/html/
COPY hosted/ /var/www/html/
EXPOSE 80
