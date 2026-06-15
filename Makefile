up:
	docker compose up -d --build

down:
	docker compose down

restart:
	docker compose down && docker compose up -d --build

logs:
	docker compose logs -f

sh:
	docker compose exec app bash

php:
	docker compose exec app php -v

composer-install:
	docker compose exec app composer install

composer-update:
	docker compose exec app composer update

artisan:
	docker compose exec app php artisan $(cmd)

migrate:
	docker compose exec app php artisan migrate

test:
	docker compose exec app php artisan test

pint:
	docker compose exec app vendor/bin/pint

phpstan:
	docker compose exec app vendor/bin/phpstan analyse

npm-install:
	docker compose run --rm node npm install

npm-dev:
	docker compose --profile frontend up -d node

npm-build:
	docker compose run --rm node npm run build
