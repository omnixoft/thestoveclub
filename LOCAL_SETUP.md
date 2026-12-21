# Local testing setup (dummy data, live website untouched)

The apps now talk to a **local** Laravel backend by default, so anything
you test — dummy orders, products, prices — stays on your laptop and
never reflects on the live website/database.

## 1. Get the code (fork branch)

```powershell
git clone -b feature/mobile-staff-api https://github.com/sakina7565/thestoveclub.git stoveclub-local
cd stoveclub-local
composer install
```

## 2. Local database + dummy data

Easiest: SQLite (no XAMPP/MySQL setup needed).

```powershell
copy .env.example .env
php artisan key:generate
```

In `.env` set:

```ini
APP_ENV=local
DB_CONNECTION=sqlite
```

(Comment out DB_HOST / DB_DATABASE / DB_USERNAME / DB_PASSWORD.)

Then:

```powershell
New-Item database\database.sqlite -ItemType File -Force
php artisan migrate:fresh --seed --seeder=DummyDataSeeder
php artisan serve --host=0.0.0.0 --port=8000
```

This creates the menu, areas, branch, tables, sample orders in every
status, and test accounts. **Password for all: `password`**

| Role | Email |
|---|---|
| Restaurant admin | admin@thestoveclub.com.pk |
| Branch manager | branch@thestoveclub.test |
| Cashier | cashier@thestoveclub.test |
| Kitchen | kitchen@thestoveclub.test |
| Waiter | waiter@thestoveclub.test |
| Rider | rider@thestoveclub.test |
| Customer | customer@thestoveclub.test |

Admin panel locally: http://127.0.0.1:8000/login

## 3. Run the customer app against local backend

```powershell
cd design-templates\stoveclub_app\stoveclub_app
flutter pub get
flutter run
```

Default API URL is `http://10.0.2.2:8000` (Android emulator → your laptop).

**Physical phone:** connect phone and laptop to the same Wi-Fi, find your
laptop IPv4 with `ipconfig`, then:

```powershell
flutter run --dart-define=API_BASE_URL=http://192.168.1.10:8000
```

(Replace `192.168.1.10` with your laptop's IPv4. Allow PHP through Windows
Firewall if prompted.)

## 4. Going live later

Nothing changes on the live server until you merge/deploy. When ready:

```powershell
flutter build apk --dart-define=API_BASE_URL=https://thestoveclub.com.pk
```

And deploy the backend branch + `php artisan migrate --force` on the server.
DummyDataSeeder refuses to run outside local/testing, so dummy data can
never be seeded on production by accident.
