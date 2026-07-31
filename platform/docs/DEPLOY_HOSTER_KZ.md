# Полный setup runbook (Hoster.kz, Docker-first)

Этот файл — полный чеклист для первого запуска на чистом сервере, первого логина и базовой эксплуатации.

## 0) Что подготовить заранее

- Git URL репозитория.
- Домен(ы), которые будут указывать на сервер.
- Публичный IP сервера.
- Cloudinary ключи (если используете загрузки медиа).
- Сильные пароли для:
  - `internal_admin` (Mission Control),
  - `tenant_admin` (админка конкретного магазина),
  - MySQL root/user (если меняете дефолты).

---

## 1) Подготовка сервера Ubuntu

```bash
sudo apt update
sudo apt install -y git curl ca-certificates
curl -fsSL https://get.docker.com | sh
sudo usermod -aG docker $USER
```

Перезайдите в SSH и проверьте:

```bash
docker --version
docker compose version
```

---

## 2) Клонирование проекта

```bash
git clone <YOUR_REPO_URL> demo-flowers
cd demo-flowers/platform
```

---

## 3) Настройка `.env` (обязательно)

```bash
cp .env.example .env
```

Минимально заполните:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://<main-domain>`
- `APP_SERVER_IP=<public-ip>`
- `DEMO_DOMAIN=<demo-domain-or-empty>`
- `CADDY_EMAIL=<email-for-ssl>`
- `TLS_ALLOW_ADDITIONAL_DOMAINS=<comma-separated-central-domains-if-any>`
- `BACKUP_RETENTION_DAYS=14`
- `BILLING_REMINDER_DAYS_BEFORE_DUE=2`
- `BILLING_SUSPEND_AFTER_OVERDUE_DAYS=3`

Cloudinary (если нужно):

```env
CLOUDINARY_CLOUD_NAME=...
CLOUDINARY_API_KEY=...
CLOUDINARY_API_SECRET=...
CLOUDINARY_URL=cloudinary://...:...@...
```

---

## 4) DNS перед первым запуском edge

Укажите A-record домена(ов) на IP сервера:

- главный домен `APP_URL`,
- при необходимости другие central домены (добавьте в `TLS_ALLOW_ADDITIONAL_DOMAINS`),
- tenant-домены можно добавлять позже через Mission Control.

---

## 5) Первый запуск (одной командой)

```bash
chmod +x scripts/setup-server.sh scripts/update-server.sh scripts/backup-server.sh
ENABLE_EDGE=1 ./scripts/setup-server.sh
```

Скрипт:
- поднимет контейнеры,
- установит зависимости,
- выполнит миграции,
- прогреет кеши.

Проверка:

```bash
docker compose ps
```

---

## 6) Создание пользователей доступа (обязательно)

После первого запуска создайте внутреннего админа:

```bash
docker compose exec app php artisan user:create "Owner" owner@example.com "StrongPass123!" internal_admin
```

Создание tenant admin (после появления tenant id):

```bash
docker compose exec app php artisan user:create "Shop Admin" shop@example.com "StrongPass123!" tenant_admin 1
```

Где `1` — это `tenant_id`.

---

## 7) Первый вход и проверка доступа

Central/Mission Control:

- `https://<main-domain>/internal/login`

Tenant admin:

- `https://<tenant-domain>/admin/login`

Проверьте, что:
- без логина `/internal/*` и `/admin/*` недоступны,
- `internal_admin` входит в Mission Control,
- `tenant_admin` входит только в свой tenant.

---

## 8) Базовый функциональный smoke test

1. В Mission Control создайте демо.
2. Добавьте/проверьте домен tenant.
3. Выставьте инвойс, отметьте payment/reminder/overdue.
4. На витрине создайте тестовый заказ.
5. В tenant admin проверьте заказы/аналитику/контент.

---

## 9) Регулярное обновление

```bash
ENABLE_EDGE=1 ./scripts/update-server.sh
```

Скрипт:
- `git pull --ff-only`
- rebuild/restart контейнеров
- `composer install`
- `php artisan migrate --force`
- refresh caches

---

## 10) Backup + daily automation (cron)

Ручной backup:

```bash
./scripts/backup-server.sh
```

Рекомендованный cron (`crontab -e`):

```bash
0 3 * * * cd /root/demo-flowers/platform && ./scripts/backup-server.sh >> /var/log/demo_flowers_backup.log 2>&1
15 3 * * * cd /root/demo-flowers/platform && docker compose exec -T app php artisan demos:expire >> /var/log/demo_flowers_demo_expire.log 2>&1
30 3 * * * cd /root/demo-flowers/platform && docker compose exec -T app php artisan billing:run-cycle >> /var/log/demo_flowers_billing_cycle.log 2>&1
```

---

## 11) Restore test (минимум раз перед первым клиентом)

1. Поднимите отдельную тестовую VM.
2. Разверните проект теми же шагами.
3. Восстановите БД из последнего `db_*.sql.gz`.
4. Восстановите `storage` и `.env` из `files_*.tar.gz`.
5. Проверьте вход, tenant routing и ключевые страницы.
6. **Cloudinary:** медиа живут в Cloudinary, не в Docker volume. После restore убедитесь, что в `.env` те же `CLOUDINARY_*` / `CLOUDINARY_URL`, иначе URL в БД останутся, но новые загрузки упадут с явной ошибкой валидации. Локальный `storage` не содержит пользовательских изображений товаров/логотипов.

Пример восстановления БД:

```bash
gunzip -c backups/db_YYYYMMDD_HHMMSS.sql.gz | docker compose exec -T mysql sh -lc 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'
```

Инвентаризация URL медиа в БД (аудит):

```bash
docker compose exec -T app php artisan cloudinary:inventory
```

---

## 12) Полезные команды эксплуатации

Логи:

```bash
docker compose logs -f app
docker compose logs -f web
docker compose logs -f caddy
```

Перезапуск:

```bash
docker compose restart
```

Остановка:

```bash
docker compose down
```

Проверка маршрутов:

```bash
docker compose exec app php artisan route:list
```
