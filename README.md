# P12-docker

Imágenes Docker propias de la práctica **P12 · SRI & SAD, qué bonita unión** (2º ASIR).
Alejandro Ramos Pérez.

Se construyen de menos a más: la segunda imagen parte de la primera.

| Nivel | Carpeta | Imagen en Docker Hub | Contenido |
|---|---|---|---|
| 1 | [`debian-php`](debian-php) | [aramper2304/debian-php](https://hub.docker.com/r/aramper2304/debian-php) | Debian 13 + Apache 2 + PHP |
| 2 | [`lamp`](lamp) | [aramper2304/lamp](https://hub.docker.com/r/aramper2304/lamp) | Nivel 1 + MariaDB: LAMP completo |

## Nivel 1: Debian + Apache + PHP

Dockerfile sobre `debian:trixie-slim` que instala Apache y el módulo de PHP. La página muestra el sistema, la versión de Apache y de PHP, el nombre del contenedor y `phpinfo()`.

```bash
docker run -d --name debian-php -p 8081:80 aramper2304/debian-php:1.0
```

## Nivel 2: LAMP en un contenedor

Parte de `aramper2304/debian-php:1.0` y añade MariaDB, el conector de PHP y `qrencode`.
El script `start.sh` arranca MariaDB, crea la base de datos `asir` con la tabla `servicios` la primera vez y después arranca Apache en primer plano.
Los datos se guardan en un volumen y el QR que enlaza a este repositorio se genera al construir la imagen.

```bash
docker run -d --name lamp -p 8082:80 -v lamp_datos:/var/lib/mysql aramper2304/lamp:1.0
```

Variables que se pueden cambiar con `-e`: `DB_NAME`, `DB_USER` y `DB_PASS`.

## Construir las imágenes

```bash
cd debian-php && docker build -t aramper2304/debian-php:1.0 .
cd ../lamp     && docker build -t aramper2304/lamp:1.0 .
```

## Nota

Lo recomendable en producción es un proceso por contenedor (Apache + PHP en uno y MariaDB en otro, unidos con Docker Compose). Aquí se juntan en una sola imagen para practicar la construcción con Dockerfile y el script de arranque.

## Despliegue

En el VPS se despliegan con Docker Compose (carpeta `despliegue`) detrás de Nginx Proxy Manager, con SSL de Let's Encrypt:

- https://php.internet4all.es
- https://lamp.internet4all.es
