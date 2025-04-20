#!/bin/sh
set -e

if [ -f "../.env" ]; then
    echo "Loading environment variables from ../.env"
    set -a
    . ../.env
    set +a
else
    echo "❌ Error: ../.env not found"
    exit 1
fi

cat > /pgadmin4/servers.json <<EOF
{
  "Servers": {
    "1": {
      "Name": "${POSTGRES_LABEL}",
      "Group": "Servers",
      "Host": "${POSTGRES_HOST}",
      "Port": ${POSTGRES_PORT},
      "MaintenanceDB": "${POSTGRES_DB}",
      "Username": "${POSTGRES_USER}",
      "Password": "${POSTGRES_PASSWORD}",
      "SSLMode": "prefer"
    }
  }
}
EOF

echo "servers.json generated at /pgadmin4/servers.json"
echo cat /pgadmin4/servers.json