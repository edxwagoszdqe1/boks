FROM php:8.2-cli
RUN docker-php-ext-install mbstring
WORKDIR /app
COPY . .
ENV DATA_PATH=/data
EXPOSE 8080
CMD php -S 0.0.0.0:${PORT:-8080} router.php