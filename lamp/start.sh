#!/bin/bash
# ============================================================
# start.sh - Arranque del LAMP: primero MariaDB y después Apache
# P12 SRI & SAD - Alejandro Ramos Pérez - 2º ASIR
# ============================================================
set -e

DATOS=/var/lib/mysql

# 1. Si la carpeta de datos está vacía (por ejemplo, un bind mount nuevo), se inicializa
if [ ! -d "$DATOS/mysql" ]; then
    echo "[start] Inicializando la carpeta de datos de MariaDB"
    mariadb-install-db --user=mysql --datadir="$DATOS" > /dev/null
fi

# 2. Arranca MariaDB en segundo plano
mkdir -p /run/mysqld && chown mysql:mysql /run/mysqld
mariadbd-safe --user=mysql --datadir="$DATOS" > /dev/null 2>&1 &

# 3. Espera hasta que MariaDB responda (máximo 30 s)
for i in $(seq 1 30); do
    mariadb-admin ping --silent && break
    sleep 1
done

# 4. Solo la primera vez: crea la base de datos, el usuario y la tabla con datos
if [ ! -d "$DATOS/$DB_NAME" ]; then
    echo "[start] Creando la base de datos $DB_NAME y el usuario $DB_USER"
    mariadb <<SQL
CREATE DATABASE \`$DB_NAME\`;
CREATE USER '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;
SQL
    mariadb "$DB_NAME" < /opt/lamp/init.sql
fi

# 5. Apache en primer plano: mientras siga en marcha, el contenedor sigue vivo
echo "[start] MariaDB lista, arrancando Apache"
exec apache2ctl -D FOREGROUND
