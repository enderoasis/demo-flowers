<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Локальная разработка Demo Flowers (Docker-first)

Проект настроен так, чтобы Composer и Laravel запускались внутри Docker-контейнеров.
Не запускайте `composer install` напрямую на хост-машине.

### Запуск контейнеров

```bash
docker compose up -d --build
```

### Установка PHP-зависимостей в контейнере

```bash
docker compose run --rm composer install --no-interaction --prefer-dist
```

### Первичная настройка Laravel в контейнере

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

### Обновление сервера одной командой

```bash
chmod +x scripts/update-server.sh
./scripts/update-server.sh
```

### Admin panels (Filament)

- **Mission Control** (central): `http://localhost:8080/internal` — leads, domains, payments, demo generator, tenants, **shop admin accounts**.
- **Tenant Admin** (per tenant domain): `http://{tenant-domain}:8080/admin` — products, categories, orders, coupons, settings, content/SEO, customers, analytics.

После `php artisan db:seed` (или первого запуска с пустой БД) создается дефолтный `internal_admin`:

- URL: `http://localhost:8080/internal/login`
- Email: `admin@demo-flowers.local`
- Пароль: `password`

Переопределите через `.env`: `INTERNAL_ADMIN_EMAIL`, `INTERNAL_ADMIN_PASSWORD`, `INTERNAL_ADMIN_NAME`.
В production используйте `php artisan user:create` с сильным паролем вместо сидера.

### Админы магазинов (логин клиента на `/admin`)

В Mission Control откройте **«Админы магазинов»** или сразу: `http://localhost:8080/internal/shop-admins`.

1. **Создать** — выберите магазин, email, имя. Поле **Пароль** заполнено автоматически (можно открыть глазом и скопировать до сохранения).
2. После сохранения — **всплывающее уведомление** (остаётся на экране) с email, паролем и URL входа на домен магазина.
3. В списке: **«Новый пароль»** — сгенерировать и снова показать в уведомлении; **«URL входа»** — ссылка на `/admin/login`.

Пароль в БД хранится только в виде хэша; **старый пароль из списка посмотреть нельзя**, только сбросить.

На домене магазина у владельца есть **«Доступ к панели»** (`/admin/shop-users`) — те же действия, только для своего тенанта.

Если пункта меню нет после обновления кода: `docker compose exec app php artisan filament:optimize-clear`

CLI (без UI):

```bash
docker compose exec app php artisan user:create "Shop Admin" owner@shop.example "TheirPassword123" tenant_admin 4
```

(`4` — ID тенанта из списка «Тенанты».)

Медиа (товары/логотипы) хранятся в **Cloudinary**; при сбое загрузки форма показывает явную ошибку и не затирает существующий URL.

### Открыть приложение

- URL приложения: `http://localhost:8080`
- Внутренний генератор демо: `http://localhost:8080/internal/demo-generator`
- Подключение доменов: `http://localhost:8080/internal/domain-onboarding`
- Mission Control оплаты: `http://localhost:8080/internal/payments`
- Тенант-витрина: откройте `http://localhost:8080` с host заголовком нужного tenant-домена (например `rose-tenant-final.demo-flowers.local`)
- Тенант-админка:
  - `http://localhost:8080/admin/orders`
  - `http://localhost:8080/admin/categories`
  - `http://localhost:8080/admin/products`
  - `http://localhost:8080/admin/settings`

### Ручной поток подключения домена

1. Создайте тенанта через генератор демо.
2. Откройте страницу доменов и добавьте домен (`example.kz`) с моделью владения:
   - `client_owned` (домен принадлежит клиенту),
   - `platform_managed` (вы покупаете через PS.kz и потом передаете клиенту).
3. Для `platform_managed` сохраните номер заказа PS.kz.
4. Настройте DNS A-запись (`@`) на `APP_SERVER_IP`.
5. Нажмите `Проверить DNS` на странице доменов.
6. Обновляйте статус передачи (`pending` -> `in_progress` -> `completed`) до завершения передачи клиенту.
7. После успешной DNS-проверки и завершения передачи (если требуется) домен готов к продакшену.

### Зафиксированные решения по стеку

- Хранение медиа: Cloudinary
- Домены и регистратор: PS.kz + проверка DNS + on-demand TLS
- Платежи SaaS: ручная оплата через Kaspi (без recurring-списаний)

### Mission Control - Kaspi платежи

- Выставление счета по тенанту (сумма, период, срок оплаты).
- Подтверждение оплаты вручную:
  - статус счета `issued -> paid`,
  - сохранение `kaspi_reference`,
  - автообновление статуса тенанта в `active`.
- Отметка `overdue` для просроченных счетов.

### Что уже реализовано

- Tenancy (stancl/tenancy) в режиме single-database на старте.
- Генератор демо создает provisioning run со статусами шагов.
- Автосидинг каталога при провижининге:
  - категории,
  - товары (базовый набор, если не передан вручную).
- Tenant storefront (`tenant.home`) выводит hero, категории и товары.
- Tenant admin (MVP):
  - управление заказами,
  - управление категориями,
  - управление товарами,
  - базовые настройки магазина.
- В админке товаров и настроек поддержана загрузка изображений в Cloudinary (если ключи заданы).
- На витрине добавлена форма заказа с сохранением заказа в БД и подготовкой сообщения в WhatsApp.

