.PHONY: help docker-up docker-down docker-build docker-logs docker-shell docker-migrate docker-test docker-seed docker-clean

help:
	@echo "Invoiceable Docker Commands"
	@echo "============================"
	@echo ""
	@echo "Setup & Start:"
	@echo "  make setup          Build and start all services"
	@echo "  make up             Start services"
	@echo "  make down           Stop services"
	@echo ""
	@echo "Development:"
	@echo "  make build          Build Docker images"
	@echo "  make shell          Enter application shell"
	@echo "  make logs           View application logs"
	@echo "  make logs-app       View app service logs only"
	@echo ""
	@echo "Database:"
	@echo "  make migrate        Run migrations"
	@echo "  make migrate-fresh  Fresh migration (drops all)"
	@echo "  make seed           Seed the database"
	@echo "  make tenant-create  Create a new tenant"
	@echo ""
	@echo "Testing:"
	@echo "  make test           Run tests"
	@echo "  make test-unit      Run unit tests only"
	@echo "  make test-feature   Run feature tests only"
	@echo ""
	@echo "Cleanup:"
	@echo "  make clean          Remove volumes and clean up"
	@echo "  make clean-all      Complete cleanup including cache"

setup: setup-hosts
	@bash scripts/docker-setup.sh

setup-hosts:
	@bash scripts/setup-hosts.sh || true

up:
	@docker-compose up -d
	@echo "✓ Services started"
	@docker-compose ps

down:
	@bash scripts/docker-down.sh
	@echo "✓ Services stopped"

build:
	@docker-compose build
	@echo "✓ Images built"

shell:
	@docker-compose exec app bash

logs:
	@docker-compose logs -f

logs-app:
	@docker-compose logs -f app

logs-db:
	@docker-compose logs -f postgres

logs-redis:
	@docker-compose logs -f redis

migrate:
	@docker-compose exec app php artisan migrate

migrate-fresh:
	@docker-compose exec app php artisan migrate:fresh

seed:
	@docker-compose exec app php artisan db:seed

tenant-create:
	@read -p "Enter tenant name: " name; \
	read -p "Enter tenant slug: " slug; \
	read -p "Enter tenant domain: " domain; \
	docker-compose exec app php artisan tenant:create "$$name" --slug=$$slug --domain=$$domain

test:
	@docker-compose exec app php artisan test

test-unit:
	@docker-compose exec app php artisan test --testsuite=Unit

test-feature:
	@docker-compose exec app php artisan test --testsuite=Feature

lint:
	@docker-compose exec app vendor/bin/pint --test

lint-fix:
	@docker-compose exec app vendor/bin/pint

composer-install:
	@docker-compose exec app composer install

composer-update:
	@docker-compose exec app composer update

npm-install:
	@docker-compose exec app npm install

npm-build:
	@docker-compose exec app npm run build

npm-dev:
	@docker-compose exec app npm run dev

clean:
	@docker-compose down -v
	@echo "✓ Containers, networks, and volumes removed"

clean-all: clean
	@rm -rf ./apps/api/storage/logs/*
	@rm -rf ./apps/api/bootstrap/cache/*
	@rm -rf ./apps/api/vendor
	@rm -rf ./apps/api/node_modules
	@echo "✓ Cache and dependencies cleared"

ps:
	@docker-compose ps

env-copy:
	@cp .env.example apps/api/.env
	@echo "✓ .env file created"

status:
	@echo "Services Status:"
	@docker-compose ps
	@echo ""
	@echo "Available Endpoints:"
	@echo "  API: http://api.laravel"
	@echo "  API (Direct): http://localhost:8000"
	@echo "  pgAdmin: http://localhost:5050"
	@echo "  Database: localhost:5432"
	@echo "  Redis: localhost:6379"
