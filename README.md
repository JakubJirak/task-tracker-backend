# Task Tracker – API

Backend osobního task trackeru, který umí sledovat i celé projekty: úkoly, události, školní
termíny, projekty s podprojekty a vlastní barevné tagy. REST API v Laravelu 12 a PHP 8.4,
přihlášení přes Sanctum (cookies pro web, tokeny pro mobil).

| Část | Repozitář |
| --- | --- |
| API | tento repozitář |
| Web (Vue) | [task-tracker-frontend](https://github.com/JakubJirak/task-tracker-frontend) |
| Mobilní aplikace (Expo) | [task-tracker-mobile](https://github.com/JakubJirak/task-tracker-mobile) |

## Vlastní deploy

Potřebujete server s Dockerem. Compose spustí API i PostgreSQL a migrace proběhnou při startu.

1. Stáhněte repozitář:

   ```sh
   git clone https://github.com/JakubJirak/task-tracker-backend.git
   cd task-tracker-backend
   ```

2. Vytvořte `.env` a doplňte svoji doménu. Klíč i heslo se vygenerují samy:

   ```sh
   cat > .env <<EOF
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:$(openssl rand -base64 32)
   APP_URL=https://tasks.example.com
   APP_PORT=127.0.0.1:8080
   DB_CONNECTION=pgsql
   DB_DATABASE=task_tracker
   DB_USERNAME=task_tracker
   DB_PASSWORD=$(openssl rand -hex 24)
   EOF
   ```

   `APP_URL` musí být přesně adresa, na které poběží web, jinak nebude fungovat přihlášení.
   Soubor `.env` nikam nenahrávejte a zazálohujte si ho.

3. Spusťte API a ověřte, že odpovídá:

   ```sh
   docker compose up -d --build
   curl http://127.0.0.1:8080/api/health
   ```

4. Pokračujte [nasazením webu](https://github.com/JakubJirak/task-tracker-frontend#vlastní-deploy),
   je tam i nastavení reverzní proxy s HTTPS.

Aktualizace: `git pull && docker compose up -d --build`. Data jsou ve volume `postgres_data`,
příkaz `docker compose down -v` je smaže.

## Lokální vývoj

Potřebujete PHP 8.4 s rozšířením `pdo_sqlite` a Composer.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

Aby se dalo přihlásit z webu na `http://localhost:5173`, přidejte do `.env`:

```dotenv
FRONTEND_URL=http://localhost:5173
SANCTUM_STATEFUL_DOMAINS=localhost:5173
```

Pak spusťte `php artisan serve`, API poběží na `http://localhost:8000`. Testy a kontroly spustí
`composer test`.

Projekt vychází z [Laravel Starter Kitu](https://github.com/nunomaduro/laravel-starter-kit)
od Nuna Madura.
