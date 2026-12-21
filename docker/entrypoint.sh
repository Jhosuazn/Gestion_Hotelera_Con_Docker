#!/bin/sh
set -eu

if [ "${HOTEL_DOCKER:-}" != "1" ] || [ "${DB_HOST:-}" != "db" ] || [ "${DB_PORT:-}" != "3306" ]; then
    echo "Esta imagen requiere la conexion db:3306 definida por Docker Compose." >&2
    exit 1
fi

cd /var/www/html
if [ "${1:-}" = "apache2-foreground" ]; then
    # Al reiniciar Docker Desktop, restart:unless-stopped no espera depends_on.
    php -r '
        require "app/Conexion.php";
        for ($intento = 0; $intento < 60; $intento++) {
            try { Conexion::conectar()->query("SELECT 1 FROM usuarios LIMIT 1"); exit(0); }
            catch (PDOException $e) { sleep(2); }
        }
        fwrite(STDERR, "MySQL no estuvo disponible en 120 segundos. Revisa el servicio db.\n");
        exit(1);
    '
    # Compose espera primero a que termine la importacion del SQL en MySQL.
    # Es la migracion original del proyecto, idempotente y solo sobre Docker.
    php scripts/migrar.php
fi

exec docker-php-entrypoint "$@"
