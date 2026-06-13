#!/bin/sh
echo "Initializing databases..."
mysql -u root -p"$MYSQL_ROOT_PASSWORD" -e "CREATE DATABASE IF NOT EXISTS \`peta_spbu\`;"
mysql -u root -p"$MYSQL_ROOT_PASSWORD" -e "CREATE DATABASE IF NOT EXISTS \`webgis_baru\`;"

echo "Importing peta_spbu.sql..."
mysql -u root -p"$MYSQL_ROOT_PASSWORD" peta_spbu < /tmp/db/peta_spbu.sql

echo "Importing webgis_baru.sql..."
mysql -u root -p"$MYSQL_ROOT_PASSWORD" webgis_baru < /tmp/db/webgis_baru.sql

echo "Database initialization completed."
