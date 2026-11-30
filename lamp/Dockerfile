# ============================================================
# Nivel 2: LAMP completo en un contenedor
# Linux (Debian 13) + Apache + MariaDB + PHP
# P12 SRI & SAD - Alejandro Ramos Pérez - 2º ASIR
# Imagen: aramper2304/lamp
# ============================================================

# Parte de la imagen del nivel 1 (Debian + Apache + PHP), ya subida a Docker Hub
FROM aramper2304/debian-php:1.0

LABEL maintainer="Alejandro Ramos Pérez (aramper2304)" \
      description="LAMP en un contenedor (Debian 13, Apache, MariaDB, PHP) - P12 SRI & SAD - 2º ASIR" \
      org.opencontainers.image.source="https://github.com/MrAlerra/P12-docker"

# URL del repositorio, para el QR (se puede cambiar con --build-arg)
ARG REPO_URL=https://github.com/MrAlerra/P12-docker

# Datos de la base de datos (se pueden cambiar con -e al arrancar)
ENV DB_NAME=asir \
    DB_USER=alejandro \
    DB_PASS=Asir2026

# Se añade la M (MariaDB), el conector de PHP y qrencode
RUN apt-get update && \
    apt-get install -y --no-install-recommends mariadb-server php-mysql qrencode && \
    rm -rf /var/lib/apt/lists/*

# El QR del repositorio de GitHub se genera al construir la imagen
RUN qrencode -s 6 -m 2 -o /var/www/html/qr.png "$REPO_URL"

# Página, datos iniciales y script de arranque
COPY index.php /var/www/html/index.php
COPY init.sql /opt/lamp/init.sql
COPY start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

# Los datos de MariaDB van en un volumen para que no se pierdan
VOLUME /var/lib/mysql

EXPOSE 80

# Un contenedor tiene un solo proceso principal: el script arranca MariaDB y luego Apache
CMD ["/usr/local/bin/start.sh"]
