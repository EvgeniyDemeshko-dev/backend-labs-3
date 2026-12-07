# Лабораторна робота №3. REST API на Laravel

**Студент:** Демешко Євгеній

API підписників і підписок за специфікацією `laravel-api-spec.yaml`. Проєкт створено через Composer (`laravel/laravel` 12). Контролери, моделі, запити, ресурси і сидери згенеровано Artisan, бізнес-логіка винесена в сервіси. Дані лежать у MySQL, база `laraval-app`.

## Що входить у проєкт

- `php-app` — Laravel API: моделі, міграції, сидери, валідація, пагінація і сортування
- `frontend` — тестовий Vue-застосунок. Запити йдуть через проксі `/php/api`
- `nginx` — роздає зібраний фронтенд і проксує `/php` на Laravel
- `docker-compose.yml` — Nginx, PHP, MySQL, Adminer

## Як запустити

Потрібні Docker і Node.js. Якщо `php-app/.env` ще немає, скопіюйте приклад: `copy php-app\.env.example php-app\.env`.

```bash
cd frontend
npm install
npm run build
cd ..
docker compose up -d
docker compose exec php php artisan migrate --seed --force
```

Після старту:

- фронтенд: http://localhost/subscribers
- API напряму: http://localhost:8081/api/subscribers
- API через Nginx: http://localhost/php/api/subscribers
- Adminer: http://localhost:8080 (система MySQL, сервер `mysql`, користувач `mysqluser`, пароль `password`, база `laraval-app`)

MySQL на хості опублікований на порту **3309**. Усередині Docker Laravel підключається до сервісу `mysql:3306`.

Параметри списку:

- `page` — номер сторінки
- `per_page` — розмір сторінки (1–100)
- `sort` — поле (`name`, `email`, `created_at` для підписників; `service`, `topic`, `expired_at`, `created_at` для підписок). Мінус на початку вмикає спадний порядок, наприклад `sort=-email`

Зупинити:

```bash
docker compose down
```
