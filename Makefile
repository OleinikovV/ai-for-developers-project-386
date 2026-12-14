# Все команды выполняются в Docker: PHP и Node на машине не нужны.
PHP = docker compose run --rm app
NODE = docker compose run --rm --no-deps web

.PHONY: up down logs generate check test lint fix race reset

up: ## Запустить проект: http://localhost:8080
	docker compose up --build

down:
	docker compose down

logs:
	docker compose logs -f

generate: ## OpenAPI из TypeSpec и клиент фронтенда из OpenAPI
	$(NODE) sh -c 'npm ci --no-audit --no-fund && npm run generate'

check: test lint ## Все обязательные проверки локально и в CI

test:
	$(PHP) sh -c 'composer install -q \
		&& bin/console doctrine:database:create --env=test --if-not-exists \
		&& bin/console doctrine:migrations:migrate --env=test --no-interaction -q \
		&& bin/phpunit'
	$(NODE) sh -c 'npm ci --no-audit --no-fund && npm run build -w frontend'

lint: ## Статический анализ, стиль и проверка типов
	$(PHP) sh -c 'composer install -q && bin/console cache:warmup -q \
		&& bin/console doctrine:database:create --env=test --if-not-exists \
		&& bin/console doctrine:migrations:migrate --env=test --no-interaction -q \
		&& vendor/bin/phpstan analyse --no-progress \
		&& vendor/bin/php-cs-fixer fix --dry-run --diff \
		&& bin/console doctrine:schema:validate --env=test'
	$(NODE) sh -c 'npm ci --no-audit --no-fund && npm run typecheck -w frontend'

fix:
	$(PHP) vendor/bin/php-cs-fixer fix

race: ## 20 одновременных записей на одно время против запущенного проекта
	docker compose exec web node scripts/race.mjs

reset: ## Остановить и удалить данные базы
	docker compose down -v
