SHELL := /bin/sh

SAIL := ./vendor/bin/sail
SAIL_COMPOSER_IMAGE := laravelsail/php84-composer:latest
USER_ID := $(shell id -u)
GROUP_ID := $(shell id -g)

.PHONY: help bootstrap vendor-install env build build-no-cache up down stop restart shell logs key test test-unit test-feature test-integration test-filter duster-lint duster-fix artisan composer sail

help:
	@printf "%s\n" \
		"bootstrap     Install dependencies, prepare .env, build and start Sail" \
		"vendor-install Install Composer dependencies with the Sail Composer image" \
		"env           Create .env from .env.example when missing" \
		"build         Build the Sail image" \
		"build-no-cache Rebuild the Sail image without cache" \
		"up            Start the Sail containers" \
		"down          Stop and remove the Sail containers" \
		"stop          Alias of down" \
		"restart       Restart the Sail containers" \
		"shell         Open a shell inside the tvmaze container" \
		"logs          Follow Sail container logs" \
		"key           Generate APP_KEY if missing" \
		"test          Run the complete Laravel test suite" \
		"test-unit     Run Unit tests" \
		"test-feature  Run Feature tests" \
		"test-integration Run opt-in integration tests against TVMaze" \
		"test-filter   Run tests with filter=..." \
		"duster-lint   Check PHP code style with Duster" \
		"duster-fix    Fix PHP code style with Duster" \
		"artisan       Pass through Artisan commands with cmd=..." \
		"composer      Pass through Composer commands with cmd=..." \
		"sail          Pass through raw Sail commands with cmd=..."

bootstrap: vendor-install env build up key
	@APP_URL=$$(awk -F= -v placeholder='$${FORWARD_APP_PORT}' '/^APP_URL=/ { app_url=$$0; sub(/^[^=]*=/, "", app_url) } /^FORWARD_APP_PORT=/ { port=$$2 } END { gsub(/^"|"$$/, "", app_url); while ((position = index(app_url, placeholder)) > 0) app_url = substr(app_url, 1, position - 1) port substr(app_url, position + length(placeholder)); print app_url }' .env); \
	printf "\nTVMaze bootstrap complete. Visit %s\n" "$$APP_URL"

vendor-install:
	mkdir -p .composer
	docker run --rm \
		-u "$(USER_ID):$(GROUP_ID)" \
		-e COMPOSER_HOME=/tmp/composer \
		-v "$(CURDIR):/var/www/html" \
		-v "$(CURDIR)/.composer:/tmp/composer" \
		-w /var/www/html \
		$(SAIL_COMPOSER_IMAGE) \
		composer install --ignore-platform-reqs

env:
	@if [ ! -f .env ]; then cp .env.example .env; fi

build:
	$(SAIL) build

build-no-cache:
	$(SAIL) build --no-cache

up:
	$(SAIL) up -d --remove-orphans

down:
	$(SAIL) down

stop: down

restart: down up

shell:
	$(SAIL) shell

logs:
	$(SAIL) logs -f

key:
	@if grep -Eq '^APP_KEY=[^[:space:]]+' .env; then \
		echo "APP_KEY already configured"; \
	else \
		$(SAIL) artisan key:generate --ansi; \
	fi

test:
	$(SAIL) test --parallel

test-unit:
	$(SAIL) php ./vendor/bin/pest tests/Unit

test-feature:
	$(SAIL) php ./vendor/bin/pest tests/Feature

test-integration:
	$(SAIL) php ./vendor/bin/pest tests/Integration

test-filter:
	$(SAIL) test --filter="$(filter)"

duster-lint:
	$(SAIL) php ./vendor/bin/duster lint

duster-fix:
	$(SAIL) php ./vendor/bin/duster fix

artisan:
	$(SAIL) artisan $(cmd)

composer:
	$(SAIL) composer $(cmd)

sail:
	$(SAIL) $(cmd)
