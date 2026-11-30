# Debian + Apache + PHP

Imagen sencilla creada con un Dockerfile propio para la práctica **P12 · SRI & SAD** (2º ASIR). Es el primer nivel del ejercicio: a partir de ella se construye la imagen LAMP ([aramper2304/lamp](https://hub.docker.com/r/aramper2304/lamp)).

## Contenido

- Debian 13 (trixie-slim)
- Apache 2 + PHP 8.4
- Página PHP con el sistema, la versión de Apache y PHP, el nombre del contenedor y `phpinfo()`

## Instrucciones del Dockerfile

FROM, LABEL, ENV, RUN, COPY, EXPOSE, HEALTHCHECK y CMD.

## Uso

```bash
docker run -d --name debian-php -p 8081:80 aramper2304/debian-php:1.0
```

Código fuente: https://github.com/MrAlerra/P12-docker
