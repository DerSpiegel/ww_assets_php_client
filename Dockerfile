# PHP CLI image for running this library's test suite.
# The official php:8.6-cli image no longer ships the mbstring extension, which PHPUnit requires.
#
# Build: docker build -t ww-assets-client-php .
#        docker build --build-arg PHP_VERSION=8.5 -t ww-assets-client-php:8.5 .
# Run:   docker run -it --rm --volume "$PWD":/usr/src/myapp --workdir /usr/src/myapp \
#          ww-assets-client-php ./vendor/bin/phpunit tests/Unit

ARG PHP_VERSION=8.6
FROM php:${PHP_VERSION}-cli

RUN if ! php -m | grep -qi '^mbstring$'; then \
        apt-get update \
        && apt-get install -y --no-install-recommends libonig-dev \
        && docker-php-ext-install mbstring \
        && rm -rf /var/lib/apt/lists/*; \
    fi
