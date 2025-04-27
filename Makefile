include environment/.env-${ENV}
SHELL := /bin/bash
.PHONY: init pre_build stop_containers remove_containers remove_volumes remove_images prune_builders clear build_postgres build_pgadmin build_laravel build_nginx build up upd down logs laravel_install laravel_migrate laravel_seed laravel_routes laravel_cache_clear
# define some variables
CONTAINER_NAMES=postgres-db-${IMG_POSTFIX} pgadmin-${IMG_POSTFIX} laravel-${IMG_POSTFIX} nginx-${IMG_POSTFIX} socketi-${IMG_POSTFIX} janus-${IMG_POSTFIX}
VOLUME_NAMES=postgres-${IMG_POSTFIX}-data
IMAGE_NAMES=${IMG_PREFIX}-postgres-db-${IMG_POSTFIX}:latest ${IMG_PREFIX}-pgadmin-${IMG_POSTFIX}:latest ${IMG_PREFIX}-laravel-${IMG_POSTFIX}:latest ${IMG_PREFIX}-nginx-${IMG_POSTFIX}:latest ${IMG_PREFIX}-socketi-${IMG_POSTFIX}:latest ${IMG_PREFIX}-janus-${IMG_PREFIX}:latest
NETWORK_NAME=environment_${IMG_POSTFIX}_net_int

init:
	cp environment/.env-${ENV} environment/.env
laravel_init:
	cp ${IMG_PREFIX}/.env-${ENV} ${IMG_PREFIX}/.env
#################################################################################################################
############################# RUN ONLY ONE TIMES WHEN YOU BUILD THE SYSTEM ######################################
#################################################################################################################
pre_build:
	docker pull php:fpm
	echo "FROM php:fpm" | docker build -t ${IMG_PREFIX}/php-${IMG_PREFIX}:latest -f - .

	docker pull quay.io/soketi/soketi:1.6-16-alpine
	echo "FROM quay.io/soketi/soketi:1.6-16-alpine" | docker build -t ${IMG_PREFIX}/socketi-${IMG_PREFIX}:latest -f - .

ifeq ($(ENV),dev)
	docker pull dpage/pgadmin4:latest
	echo "FROM dpage/pgadmin4:latest" | docker build -t ${IMG_PREFIX}/pgadmin-${IMG_PREFIX}:latest -f - .
endif

	docker pull postgres:latest
	echo "FROM postgres:latest" | docker build -t ${IMG_PREFIX}/postgres-${IMG_PREFIX}:latest -f - .

	docker pull composer:latest
	echo "FROM composer:latest" | docker build -t ${IMG_PREFIX}/composer-${IMG_PREFIX}:latest -f - .

ifeq ($(ENV),prod)
	docker pull nginx:alpine
	echo "FROM nginx:alpine" | docker build -t ${IMG_PREFIX}/nginx-${IMG_PREFIX}:latest -f - .
endif

	@echo "----------------- Creating PyTorch base image -------------------"
	docker pull pytorch/pytorch:2.1.0-cuda12.1-cudnn8-runtime
	echo "FROM pytorch/pytorch:2.1.0-cuda12.1-cudnn8-runtime" | docker build -t ${IMG_PREFIX}/janus-${IMG_PREFIX}:latest -f - .

	@echo "All base images created successfully."

#################################################################################################################
############################# RUN ONLY ONE TIMES WHEN YOU BUILD THE SYSTEM ######################################
#################################################################################################################
# clearing
stop_containers:
	@echo "----------------- Stop all containers -------------------"
	docker stop $(CONTAINER_NAMES) || echo "Some containers are not running or already stopped"
remove_containers:
	@echo "----------------- Remove all containers -------------------"
	docker rm -f $(CONTAINER_NAMES) || echo "Some containers not found or already removed"
remove_volumes:
	@echo "----------------- Remove all volumes -------------------"
	docker volume rm $(VOLUME_NAMES) || echo "Some volumes not found or already removed"
remove_images:
	@echo "----------------- Remove all images -------------------"
	docker rmi -f $(IMAGE_NAMES) || echo "Some images not found or already removed"
prune_builders:
	@echo "----------------- Prune all builders -------------------"
	docker builder prune -a
remove_networks:
	@echo "----------------- Remove networks -------------------"
	docker network rm $(NETWORK_NAME) || echo "Network not found or already removed"

clear: stop_containers remove_containers remove_volumes remove_images prune_builders remove_networks

#################################################################################################################
############################# RUN ONLY ONE TIMES WHEN YOU BUILD THE SYSTEM ######################################
#################################################################################################################
# env vars into the yamls
build_yaml:
	@echo "----------------- Building yaml files -------------------"
	set -a; source environment/.env; set +a; \
	envsubst < environment/docker-compose-build-${ENV}-env.yaml > environment/docker-compose-build-${ENV}.yaml && \
	envsubst < environment/docker-compose-ci-${ENV}-env.yaml > environment/docker-compose-ci-${ENV}.yaml && \
	envsubst < environment/docker-compose-${ENV}-env.yaml > environment/docker-compose-${ENV}.yaml

#################################################################################################################
############################# RUN ONLY ONE TIMES WHEN YOU BUILD THE SYSTEM ######################################
#################################################################################################################
# building
build_postgres:
	@echo "----------------- Building Postgres image -------------------"
	docker compose --progress plain --env-file environment/.env -f environment/docker-compose-build-${ENV}.yaml build postgres-db-${IMG_POSTFIX} --no-cache
build_pgadmin:
ifeq ($(ENV),dev)
	@echo "----------------- Building Postgres image -------------------"
	docker compose --progress plain --env-file environment/.env -f environment/docker-compose-build-${ENV}.yaml build pgadmin-${IMG_POSTFIX} --no-cache
endif
build_laravel:
	@echo "----------------- Building PHP image -------------------"
	docker compose --progress plain --env-file environment/.env -f environment/docker-compose-build-${ENV}.yaml build laravel-${IMG_POSTFIX} --no-cache
build_socketi:
	@echo "----------------- Building Socketi image -------------------"
	docker compose --progress plain --env-file environment/.env -f environment/docker-compose-build-${ENV}.yaml build socketi-${IMG_POSTFIX} --no-cache
build_nginx:
ifeq ($(ENV),prod)
	@echo "----------------- Building NGINX image -------------------"
	docker compose --progress plain --env-file environment/.env -f environment/docker-compose-build-${ENV}.yaml build nginx-${IMG_POSTFIX} --no-cache
endif
build_janus:
	@echo "----------------- Building Janus API image -------------------"
	docker compose --progress plain --env-file environment/.env -f environment/docker-compose-build-${ENV}.yaml build janus-${IMG_POSTFIX} --no-cache

build: build_postgres build_pgadmin build_laravel build_nginx build_socketi build_janus

#################################################################################################################
############################# RUN ONLY ONE TIMES WHEN YOU BUILD THE SYSTEM ######################################
#################################################################################################################
# create the "main" Laravel system with basic auth
install:
	@echo "----------------- Install Laravel -------------------"
	docker compose --env-file environment/.env -f environment/docker-compose-ci-${ENV}.yaml up -d postgres-db-${IMG_POSTFIX} laravel-${IMG_POSTFIX}
	docker compose -f environment/docker-compose-ci-${ENV}.yaml logs --tail=100 -f laravel-${IMG_POSTFIX}
	@echo "----------------- Waiting for Laravel installations to complete -------------------"
	docker wait $(LARAVEL_HOST)
	@echo "----------------- Stopping and removing containers -------------------"
	docker compose --env-file environment/.env -f environment/docker-compose-ci-${ENV}.yaml down

provision: build install

#----------------------------------------------------------------------------------------------------------------#
#----------------------------------------- YOU CAN USE THEM ANYTIME ---------------------------------------------#
#----------------------------------------------------------------------------------------------------------------#
# managing
up:
	@echo "----------------- Starting Docker containers -------------------"
	docker compose --env-file environment/.env -f environment/docker-compose-${ENV}.yaml up --remove-orphans
upd:
	@echo "----------------- Starting Docker containers -------------------"
	docker compose --env-file environment/.env -f environment/docker-compose-${ENV}.yaml up -d --remove-orphans
down:
	@echo "----------------- Stopping Docker containers -------------------"
	docker compose --env-file environment/.env -f environment/docker-compose-${ENV}.yaml down --remove-orphans
ps:
	@echo "----------------- Listing running Docker containers -------------------"
	docker ps
logs:
	@echo "----------------- Following Docker logs -------------------"
	docker compose logs -f

# testing the system
test_laravel:
	@echo "----------------- Accessing Laravel application -------------------"
	@echo "Opening Laravel application in the default browser..."
	@echo "URL: http://localhost:8000"
	@if command -v xdg-open > /dev/null; then \
		xdg-open http://localhost:8000; \
	elif command -v open > /dev/null; then \
		open http://localhost:8000; \
	elif command -v start > /dev/null; then \
		start http://localhost:8000; \
	else \
		echo "Cannot open browser automatically. Please open http://localhost:8000 manually"; \
	fi
	@echo "You can access Laravel at http://localhost:8000"
	@docker exec -it laravel-${IMG_POSTFIX} php artisan route:list

verify_prod:
	@echo "Checking live Laravel demo..."
	curl -I https://demo-stylist.store
	docker ps --format "table {{.Names}}\t{{.Status}}" | grep -E "laravel|postgres|nginx"
	docker exec -it laravel-${IMG_POSTFIX} php artisan route:list

# running the system on local
local_serve:
	@echo "----------------- Starting Laravel development server -------------------"
	@echo "Starting Laravel development server at http://localhost:8000"
	docker exec -it laravel-${IMG_POSTFIX} php artisan serve --host=${LARAVEL_INTERNAL} --port=8000

# Laravel specific commands (you can run them in the docker instance, too)
composer:
	@echo "----------------- Running Composer install -------------------"
	docker exec -it laravel-${IMG_POSTFIX} composer install --no-interaction --optimize-autoloader --no-dev

laravel_migrate:
	@echo "----------------- Running Laravel migrations -------------------"
	docker exec -it laravel-${IMG_POSTFIX} php artisan migrate --force

laravel_routes:
	@echo "----------------- Listing Laravel routes -------------------"
	docker exec -it laravel-${IMG_POSTFIX} php artisan route:list

laravel_cache_clear:
	@echo "----------------- Clearing Laravel cache -------------------"
	docker exec -it laravel-${IMG_POSTFIX} php artisan cache:clear
	docker exec -it laravel-${IMG_POSTFIX} php artisan config:clear
	docker exec -it laravel-${IMG_POSTFIX} php artisan view:clear
	docker exec -it laravel-${IMG_POSTFIX} php artisan route:clear

# Update dependencies
janus_update_deps:
	@echo "----------------- Updating Janus dependencies -------------------"
	cd environment/docker/janus && \
	pip freeze | grep -E 'flask|gunicorn|transformers|accelerate|sentencepiece|protobuf|safetensors|pillow|attrdict|einops|diffusers|timm|ftfy' > requirements.txt
	@echo "Updated requirements.txt with latest dependency versions"

# Install dependencies into current environment for testing
janus_install_deps:
	@echo "----------------- Installing Janus dependencies locally -------------------"
	pip install -r environment/docker/janus/requirements.txt