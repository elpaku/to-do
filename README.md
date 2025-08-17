# To-do App (Laravel 12 + Blade)

Aplikacja **To-do** zbudowana w Laravel 12, z interfejsem Blade + Alpine.js. Pozwala zarządzać zadaniami (widok tabela/karty, filtrowanie, statusy) oraz udostępnia prosty endpoint API zabezpieczony tokenem Laravel Sanctum. Obsługiwany jest tryb jasny/ciemny/systemowy.

---

## Funkcjonalności

- **Autoryzacja**
    - Rejestracja, logowanie, reset hasła, weryfikacja e-mail
- **Zadania**
    - Dodawanie / edycja / usuwanie / podgląd
    - Widok **tabeli** oraz **kart**
    - Statusy: `to-do`, `in-progress`, `done` + liczniki
    - Filtrowanie po statusie (klikalne karty) i wyszukiwarka
- **Dashboard**
    - Karty statystyk i szybkie akcje
- **Ustawienia użytkownika**
    - Profil (imię/e-mail)
    - Zmiana hasła
    - **Wygląd** (jasny / ciemny / systemowy) - zapisywany w `localStorage`
    - **Token API** - generowanie/reset tokenu i podgląd zadań w zewnętrznym oknie
- **API**
    - `GET /api/tasks` - zwraca zadania zalogowanego użytkownika (autoryzacja przez Bearer token Sanctum)
    - Publiczny podgląd zadań po wklejeniu tokenu: `/public/tasks?token=…` (widok HTML do testów)

---

## Jak uruchomić

1. Zainstaluj zależności i przygotuj środowisko:

    git clone <adres-repo>
    cd todolist
    composer install
    npm install
    cp .env.example .env
    php artisan key:generate

2. Skonfiguruj bazę danych w `.env`, a następnie uruchom migracje:

    php artisan migrate --seed

    przykładowy użytkownik:
    'name' => 'bob',
    'email' => 'bob@example.com',
    'password' => 'password',

3. Zbuduj front-end (Vite) lub w trybie deweloperskim:

    npm run build

    # lub

    npm run dev

4. Uruchom aplikację (Herd lub Artisan):

    php artisan serve

    # Herd: skonfiguruj host, np. http://todolist.test

Odwiedź w przeglądarce: `http://127.0.0.1:8000` lub `http://todolist.test`.

---

## Konfiguracja motywu (jasny/ciemny/systemowy)

- Wybór motywu dostępny jest w **Ustawienia → Wygląd** oraz na stronie powitalnej.
- Preferencja zapisywana jest lokalnie w przeglądarce (`localStorage`, klucz `theme`).
- Opcje: `light`, `dark`, `system` (dopasowanie do systemu).

---

## Token API (Sanctum)

- Przejdź do **Ustawienia → Token API**.
- Kliknij **„Wygeneruj / Zresetuj token”** - pojawi się _plaintext token_ (widoczny tylko raz).
- Skopiuj token - będziesz go używać jako **Bearer** przy zapytaniach do API.
- Link do podglądu zadań w zewnętrznym oknie: `/public/tasks?token=TWÓJ_TOKEN` (HTML do testów integracji).

> Uwaga: w razie wycieku - zresetuj token w tej samej zakładce.

---

## API

### Endpoint

`GET /api/tasks`

### Nagłówki

- `Authorization: Bearer <TWÓJ_TOKEN>`
- `Accept: application/json`

### Przykłady (curl)

    curl -H "Authorization: Bearer <TWÓJ_TOKEN>" -H "Accept: application/json" \
      http://todolist.test/api/tasks

    # lub na serwerze developerskim
    curl -H "Authorization: Bearer <TWÓJ_TOKEN>" -H "Accept: application/json" \
      http://127.0.0.1:8000/api/tasks

### Postman

1. Utwórz request **GET** na `/api/tasks`.
2. W „Headers” dodaj:
    - `Authorization: Bearer <TWÓJ_TOKEN>`
    - `Accept: application/json`
3. Wyślij - otrzymasz JSON z listą zadań.

---

## Testy (PHPUnit)

Uruchom wszystkie testy:

    php artisan test

Uruchom testy z większą szczegółowością:

    php artisan test -v

(W repo znajdują się przykładowe testy Feature dla zadań i użytkowników).

---

## Struktura (skrót)

- `app/Models/Task.php` - model zadań
- `app/Http/Controllers/TaskController.php` - CRUD dla zadań (widoki Blade)
- `app/Http/Controllers/API/TaskApiController.php` - endpoint `GET /api/tasks`
- `resources/views/tasks/*.blade.php` - widoki listy/kart, create/edit/show
- `resources/views/settings/*` - profil, hasło, wygląd, token API
- `routes/web.php` - trasy web (Blade)
- `routes/api.php` - trasa `GET /api/tasks` (middleware `auth:sanctum`)
- `database/migrations/*` - migracje tabel (w tym `personal_access_tokens` po instalacji Sanctum)

---

## Wymagania

- PHP 8.2+
- Laravel 12
- Node 20+ (Vite)
- Baza danych (MySQL/MariaDB/SQLite/PostgreSQL)
- (opcjonalnie) Laravel Herd

---

## Licencja

MIT
