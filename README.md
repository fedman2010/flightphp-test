# Test project on Flightphp

Requirements: `php7.4 or higher, mysql, composer`

Setup steps:

1. Run `composer install`
2. Create DB in MySQL
3. Change config in `app/config/database.php` to connect project to your DB
4. Run console command `php init.php` to initilize tables
5. Start local server `php -S localhost:8000 -t public/`
