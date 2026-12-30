# Production image: WordPress + the UGM AI CoE theme baked in.
# The official image copies /usr/src/wordpress into /var/www/html on first run.
FROM wordpress:php8.3-apache

COPY ugm-ai-coe /usr/src/wordpress/wp-content/themes/ugm-ai-coe
COPY docker/php-uploads.ini /usr/local/etc/php/conf.d/ugm-uploads.ini

# Uploads and wp-config.php should live in a volume at runtime.
