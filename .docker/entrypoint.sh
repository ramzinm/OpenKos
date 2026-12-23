#!/bin/sh

set -eu

if [ "$(id -u)" -eq 0 ]; then
    mkdir -p /app/storage/app/private
    chown -R www-data:www-data /app/storage/app/private
    exec gosu www-data "$0" "$@"
fi

mkdir -p \
    bootstrap/cache \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

should_optimize=false

if [ "${1:-}" = "frankenphp" ]; then
    should_optimize=true
fi

if [ "${1:-}" = "php" ] && [ "${2:-}" = "artisan" ]; then
    case "${3:-}" in
        queue:work|schedule:work)
            should_optimize=true
            ;;
    esac
fi

if [ "$should_optimize" = true ] && [ "${LARAVEL_OPTIMIZE:-true}" = true ]; then
    php artisan optimize --ansi
fi

exec "$@"
