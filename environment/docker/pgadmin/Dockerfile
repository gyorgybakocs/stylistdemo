ARG IMG_PREFIX
FROM ${IMG_PREFIX}/pgadmin-${IMG_PREFIX}:latest

USER root

COPY .env ../.env
COPY docker/pgadmin/scripts/generate_servers_json.sh .
RUN chmod +x generate_servers_json.sh
RUN ./generate_servers_json.sh

USER pgadmin