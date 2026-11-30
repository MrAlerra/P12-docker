# ============================================================
# Nivel 1: Debian 13 + Apache 2 + PHP
# P12 SRI & SAD - Alejandro Ramos Pérez - 2º ASIR
# Imagen: aramper2304/debian-php
# ============================================================

# Imagen base: Debian 13 (trixie) en su versión reducida
FROM debian:trixie-slim

# Metadatos de la imagen
LABEL maintainer="Alejandro Ramos Pérez (aramper2304)" \
      description="Debian 13 + Apache 2 + PHP - P12 SRI & SAD - 2º ASIR" \
      org.opencontainers.image.source="https://github.com/MrAlerra/P12-docker"

# Instalación sin preguntas y zona horaria
ENV DEBIAN_FRONTEND=noninteractive \
    TZ=Europe/Madrid

# Apache, el módulo de PHP para Apache y curl (para el HEALTHCHECK).
# Se borra la caché de apt y la página por defecto para que la imagen pese menos.
RUN apt-get update && \
    apt-get install -y --no-install-recommends apache2 libapache2-mod-php curl ca-certificates && \
    rm -rf /var/lib/apt/lists/* /var/www/html/index.html

# Página PHP propia
COPY index.php /var/www/html/index.php

# Puerto en el que escucha Apache (solo lo documenta)
EXPOSE 80

# Comprueba cada 30 s que Apache responde
HEALTHCHECK --interval=30s --timeout=3s CMD curl -fs http://localhost/ || exit 1

# Apache en primer plano: es el proceso principal del contenedor
CMD ["apache2ctl", "-D", "FOREGROUND"]
