PawTreats simplified version

Что изменено:
1. Весь основной код сайта перенесён в app/Http/Controllers/WebController.php.
2. Из обычных контроллеров оставлены HomeController и WebController. Стандартная папка Auth оставлена для регистрации и входа Laravel.
3. В resources/views убраны папки admin, catalog, cart, profile, pages, partials и т.д.
4. Теперь в resources/views лежат обычные blade-файлы, а папки остались только auth и layouts.
5. База данных, миграции, сидеры, дизайн, стили и маршруты страниц по смыслу не менялись.

После замены лучше выполнить:
php artisan view:clear
php artisan cache:clear
php artisan route:clear
