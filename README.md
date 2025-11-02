git clone https://github.com/arun300996/laraveltest.git
cd laravel-practical-exam
composer install
cp .env.example .env

APP_NAME="Laravel Catalog API"
APP_URL=

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_exam
DB_USERNAME=root
DB_PASSWORD=
php artisan key:generate
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate --seed
php artisan serve


curl -X POST http://127.0.0.1:8000/api/auth/register ^
 -H "Content-Type: application/json" ^
 -d "{\"name\":\"Varun\",\"email\":\"varun@example.com\",\"password\":\"password\",\"password_confirmation\":\"password\"}"

curl -X POST http://127.0.0.1:8000/api/auth/login ^
 -H "Content-Type: application/json" ^
 -d "{\"email\":\"varun@example.com\",\"password\":\"password\"}"

curl -X GET http://127.0.0.1:8000/api/categories ^
 -H "Authorization: Bearer <your-token>"

curl -X GET "http://127.0.0.1:8000/api/categories/electronics/items?per_page=5&sort=price_desc" ^
 -H "Authorization: Bearer <your-token>"
