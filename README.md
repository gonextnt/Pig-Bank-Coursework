# Pig Bank

Курсовой проект на Laravel 12 и MySQL. Для локального запуска используется MariaDB из XAMPP.

## Локальный запуск

1. Запустите MySQL в панели XAMPP. При первой настройке создайте пустую базу `pig_bank` с кодировкой `utf8mb4` и импортируйте [SQL из ТЗ](database/sql/05_Pig_Bank_MySQL.sql). Импорт выполняется один раз.
2. В папке проекта выполните `composer install`. На рабочем ПК Composer также доступен через `C:/xampp/php/php.exe ../local-tools/composer.phar install`.
3. При первой настройке скопируйте `.env.example` в `.env`, проверьте параметры БД и выполните `C:/xampp/php/php.exe artisan key:generate`.
4. Выполните `C:/xampp/php/php.exe artisan serve --host=127.0.0.1 --port=8000` и откройте [страницу вклада](http://127.0.0.1:8000/private.html#deposits).

## Условия вклада

Маршрут `/private.html` вызывает `DepositTermsController::show()`. Контроллер находит вклад с кодом `standard` и читает строку `deposit_terms` с наибольшей версией. Blade-шаблон выводит ставку в процентах, сумму в рублях и срок в месяцах.

Перенесённые страницы находятся в `resources/views`, а CSS и изображения в `public`.
