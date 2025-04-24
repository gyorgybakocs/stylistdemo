#!/bin/bash
set -e

PRE_BUILD=$1

printf "===========================================================\n"
printf "====== Deploy Laravel-NGINX-PostgresDB on production ======\n"
printf "===========================================================\n\n"

printf "====== GIT PULL latest code ======\n"
git pull origin master

printf "====== UPDATE environment/.env ======\n"
make ENV=prod init

if [ "$PRE_BUILD" = true ]; then
  printf "\n====== pull images fron docker.io ======\n"
  make ENV=prod pre_build
fi

printf "\n====== Cleaning ======\n"
make ENV=prod clear

printf "\n====== Creating correct docker-compose files for build, ci and up ======\n"
make ENV=prod build_yaml

printf "\n====== BUILD Laravel, PG, NGINX containers ======\n"
make ENV=prod build

printf "\n====== UPDATE Laravel .env ======\n"
cp stylistdemo/.env-prod stylistdemo/.env

printf "\n====== a post-install ======\n"
make ENV=prod install

printf "\n====== START containers ======\n"
make ENV=prod upd

#printf "\n====== Run Composer install ======\n"
#make ENV=prod composer
#
#printf "\n====== Run Laravel migrations ======\n"
#make ENV=prod laravel_migrate
#
#printf "\n====== Clear Laravel cache ======\n"
#make ENV=prod laravel_cache_clear

printf "\n====== Verify deployment ======\n"
make ENV=prod verify_prod
