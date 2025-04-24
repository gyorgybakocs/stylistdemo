ARG IMG_PREFIX
FROM ${IMG_PREFIX}/nginx-${IMG_PREFIX}:latest

RUN apk update && apk add --no-cache \
    curl \
    bash \
    openssl

COPY docker/nginx/includes/ /etc/nginx/includes/
COPY docker/nginx/conf.d/ /etc/nginx/conf.d/
COPY docker/nginx/conf/ /etc/nginx/

HEALTHCHECK --interval=30s --timeout=3s --start-period=10s --retries=3 \
  CMD curl --fail -k https://localhost/ || exit 1

EXPOSE 80 443

ENTRYPOINT ["nginx", "-g", "daemon off;"]
