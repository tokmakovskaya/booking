# Booking · онлайн-запись на услуги

Клиент находит предприятие, выбирает услугу и свободное время специалиста. Администратор ведёт справочники, публикует новости, задаёт смены и обрабатывает заявки. В роли заказа выступает запись на конкретный визит.

Учебный проект для локальной демонстрации. Проверен на macOS с PHP 8.3, Composer 2, Node.js 22, MySQL 8.4 и SQLite. Стек включает Laravel 10, Eloquent, Laravel UI, Blade, Bootstrap, Vite и Laravel-admin 1.8. У зависимостей этой версии есть известные уязвимости. Используйте только тестовые данные и локальный адрес. Не размещайте приложение в открытом доступе.

## Установка

Нужны Git, PHP с mbstring, XML, PDO SQLite и для MySQL также PDO MySQL, Composer, Node.js и npm.

```sh
git clone https://github.com/tokmakovskaya/booking.git
cd booking
cp .env.example .env
composer install
php artisan key:generate
npm ci
npm run build
php artisan vendor:publish --tag=laravel-admin-assets
```

Выберите одну базу для новой установки. Оставьте APP_ENV=local.

* **MySQL**. В phpMyAdmin создайте пустую базу booking с кодировкой utf8mb4. Предоставьте локальному пользователю права на неё. Заполните DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME и DB_PASSWORD в .env.
* **SQLite**. Выполните `touch database/db.sqlite` и `echo "$PWD/database/db.sqlite"`. Укажите в .env значение sqlite для DB_CONNECTION и выведенный абсолютный путь в кавычках для DB_DATABASE.

```sh
php artisan migrate --seed
php artisan serve --host=127.0.0.1
```

При первом заполнении сохраните случайный пароль из строки `editor` в терминале. Обычный пользователь регистрируется отдельно. Для обновления демонстрационной недели выполните `php artisan db:seed --class=DemoSeeder`. Существующие пересекающиеся смены сохраняются.

## Проверка сценария

1. Откройте [главную](http://127.0.0.1:8000/) и новость. В [каталоге](http://127.0.0.1:8000/businesses) найдите «Линия», выберите стрижку у Анны на завтра.
2. Выберите время, зарегистрируйтесь с учебным email и паролем от 8 символов. Укажите вымышленный телефон из 7–15 цифр. Проверьте цену и статус в [кабинете](http://127.0.0.1:8000/home).
3. В другом окне войдите в [панель](http://127.0.0.1:8000/admin) как editor. В «Записях» подтвердите заявку. Обновите кабинет клиента, отмените будущий визит и снова откройте расписание. Время снова доступно.
4. В «Расписании» добавьте смену без пересечений. В [руководстве по панели](app/Admin/README.md) описаны формы и архив. Для просмотра маршрутов выполните `php artisan route:list`.

## Карта приложения

| Доступ | Маршруты | Действия |
|---|---|---|
| Все | /, /news, /news/{id}, /businesses, /businesses/{id} | Публикации, поиск по названию, услуги |
| Все | /services/{id}/schedule | Выбор даты и исполнителя |
| Гость | /register, /login | Регистрация и вход |
| Клиент | /appointments/create, POST /appointments | Телефон, комментарий, подтверждение времени |
| Клиент | /home, PATCH /appointments/{id}/cancel | Список своих визитов и отмена до начала |
| Администратор | /admin/news, /admin/businesses, /admin/services, /admin/specialists | Создание, просмотр, изменение, публикация или архивирование |
| Администратор | /admin/work-intervals, /admin/appointments | Смены, фильтры и обработка заявок |

## Данные и связи

Таблица users уже хранит клиента и его электронную почту. Учётные записи администратора хранятся отдельно в admin_users. Таблица news остаётся общей для платформы. Для новых таблиц первичный ключ id — BIGINT UNSIGNED AUTO_INCREMENT. Все внешние ключи с суффиксом _id имеют тип BIGINT UNSIGNED. В каждой новой таблице предусмотрены created_at и updated_at типа TIMESTAMP NULL. Знак ? означает, что поле допускает NULL.

| Новая таблица | Поля помимо id и временных меток |
|---|---|
| businesses | name VARCHAR(150), address VARCHAR(255), phone VARCHAR(32), timezone VARCHAR(64), description TEXT?, is_active BOOLEAN, deleted_at TIMESTAMP? |
| services | business_id, name VARCHAR(150), description TEXT?, duration_minutes SMALLINT UNSIGNED, price DECIMAL(10,2), is_active BOOLEAN, deleted_at TIMESTAMP? |
| specialists | business_id, name VARCHAR(150), position VARCHAR(120), bio TEXT?, is_active BOOLEAN, deleted_at TIMESTAMP? |
| service_specialist | service_id, specialist_id. Уникальная пара (service_id, specialist_id) |
| work_intervals | specialist_id, starts_at DATETIME, ends_at DATETIME. Индекс (specialist_id, starts_at) |
| appointments | user_id, service_id, specialist_id, starts_at DATETIME, ends_at DATETIME, price DECIMAL(10,2), phone VARCHAR(32), comment TEXT?, status VARCHAR(20), cancelled_at DATETIME?. Индексы (specialist_id, starts_at, ends_at) и (user_id, starts_at) |

Цена и время окончания фиксируются при оформлении заказа. Изменение цены или продолжительности услуги не пересчитывает существующий заказ. Время хранится в UTC, на экране отображается с учётом часового пояса предприятия. Для сохранения истории связанные с заказами справочники архивируются. Физическое удаление связанных данных ограничивается внешними ключами.

### Связи

- businesses 1 → N services и businesses 1 → N specialists.
- services N ↔ M specialists через service_specialist. Можно назначить услугу только специалисту того же предприятия.
- specialists 1 → N work_intervals.

- users, services и specialists имеют по отношению 1 → N к appointments.

```mermaid
erDiagram
    businesses |o--o{ news : publishes
    businesses ||--o{ services : offers
    businesses ||--o{ specialists : employs
    services ||--o{ service_specialist : includes
    specialists ||--o{ service_specialist : performs
    specialists ||--o{ work_intervals : works
    users ||--o{ appointments : books
    services ||--o{ appointments : requested
    specialists ||--o{ appointments : handles
```

## Правила записи

[Schedule](app/Services/Schedule.php) строит варианты начала через 15 минут от начала смены. Визит целиком помещается в смену. При сохранении транзакция повторно проверяет доступность и берёт цену из базы. В MySQL операции с расписанием одного специалиста блокируют его строку на время проверки. Для проверки параллельных запросов используйте MySQL.

Ожидающая заявка (pending) и подтверждённая (confirmed) занимают время. Администратор подтверждает ожидающую заявку, отменяет активную (cancelled) или завершает подтверждённую после окончания визита (completed). Изменение и удаление смены с активными записями запрещено.

## Новости предприятий

В /admin/news выберите предприятие при создании или изменении новости. Если поле пустое, публикация относится к платформе Booking. Внешний ключ news.business_id допускает NULL. При обновлении существующей установки выполните `php artisan migrate`. Прежние новости останутся общими, пока администратор не назначит им предприятие.

Главная показывает три последние доступные публикации. В /news выводится вся лента. Название предприятия ведёт к его услугам и собственным новостям. Деактивация и архивирование предприятия скрывают его материалы, в том числе по прямому адресу. После восстановления активного предприятия снова действуют обычные условия публикации.
