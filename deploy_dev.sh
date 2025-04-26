#!/bin/bash
set -e

PRE_BUILD=$1

printf "===========================================================\n"
printf "====== Deploy Laravel-NGINX-PostgresDB on dev ======\n"
printf "===========================================================\n\n"

printf "====== UPDATE environment/.env ======\n"
make ENV=dev init

if [ "$PRE_BUILD" = true ]; then
  printf "\n====== pull images fron docker.io ======\n"
  make ENV=dev pre_build
fi

printf "\n====== Cleaning ======\n"
make ENV=dev clear

printf "\n====== Creating correct docker-compose files for build, ci and up ======\n"
make ENV=dev build_yaml

printf "\n====== BUILD Laravel, PG, NGINX containers ======\n"
make ENV=dev build

printf "\n====== UPDATE Laravel .env and log ======\n"
cp stylistdemo/.env-dev stylistdemo/.env
chown www-data:www-data stylistdemo/storage/logs/laravel.log

printf "\n====== START containers ======\n"
make ENV=dev upd

printf "\n====== Run Composer install ======\n"
make ENV=dev composer

printf "\n====== Run Laravel migrations ======\n"
make ENV=dev laravel_migrate

printf "\n====== Clear Laravel cache ======\n"
make ENV=dev laravel_cache_clear

printf "\n====== Verify deployment ======\n"
make ENV=dev test_laravel
