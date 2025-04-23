ARG IMG_PREFIX
FROM ${IMG_PREFIX}/nginx-${IMG_PREFIX}:latest

RUN apk update && apk add --no-cache \
    bash \
    openssl

COPY docker/nginx/includes/ /etc/nginx/includes/
COPY docker/nginx/conf.d/ /etc/nginx/conf.d/
COPY docker/nginx/conf/ /etc/nginx/

RUN set -x ; \
  addgroup -g 82 -S www-data ; \
  adduser -u 82 -D -S -G www-data www-data

RUN chown -R www-data:www-data /var/log/nginx

HEALTHCHECK --interval=30s --timeout=3s --start-period=10s --retries=3 \
    CMD wget --quiet --tries=1 --spider http://localhost || exit 1

EXPOSE 80 443

ENTRYPOINT ["nginx", "-g", "daemon off;"]
