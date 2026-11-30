# LAMP en un contenedor

Linux (Debian 13), Apache, MariaDB y PHP dentro de una sola imagen, creada con un Dockerfile propio para la práctica **P12 · SRI & SAD** (2º ASIR). Es el segundo nivel: parte de [aramper2304/debian-php](https://hub.docker.com/r/aramper2304/debian-php).

## Contenido

- Base: `aramper2304/debian-php:1.0` (Debian 13 + Apache 2 + PHP 8.4)
- MariaDB y el conector `php-mysql`
- Script `start.sh`: arranca MariaDB, crea la base de datos `asir` y la tabla `servicios` la primera vez, y deja Apache en primer plano
- Volumen en `/var/lib/mysql` para conservar los datos
- QR al repositorio de GitHub generado con `qrencode` durante el build

## Instrucciones del Dockerfile

FROM, LABEL, ARG, ENV, RUN, COPY, VOLUME, EXPOSE y CMD.

## Uso

```bash
docker run -d --name lamp -p 8082:80 -v lamp_datos:/var/lib/mysql aramper2304/lamp:1.0
```

Variables: `DB_NAME` (asir), `DB_USER` (alejandro) y `DB_PASS`.

Código fuente: https://github.com/MrAlerra/P12-docker
