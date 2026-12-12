FROM php:8.3-apache
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'session.use_strict_mode=1\nsession.cookie_httponly=1\nsession.cookie_secure=1\nsession.cookie_samesite=Lax\nsession.gc_maxlifetime=3600\nexpose_php=Off\npost_max_size=8K\nfile_uploads=Off\n' > "$PHP_INI_DIR/conf.d/guest.ini" \
    && printf '<Directory /var/www/html>\nOptions -Indexes\n</Directory>\nServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-enabled/guest.conf
COPY hosted/ /var/www/html/
EXPOSE 80
