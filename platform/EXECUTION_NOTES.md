# Demo Flowers - Execution Notes

## Implemented in this execution

- Scaffolded Laravel app in `platform/`
- Switched workflow to Docker-first (no host Composer required)
- Copied template static assets into:
  - `public/css`
  - `public/js`
  - `public/img`
  - `public/scrolling`
  - `public/slick`
- Added internal metadata generator:
  - `GET /internal/demo-generator`
  - `POST /internal/demo-generator`
- Added template preview route:
  - `GET /template-preview`
- Added metadata service and schema defaults:
  - `app/Services/DemoProvisioningService.php`
  - `config/demo_generator.php`
- Added Cloudinary + PS.kz service config placeholders:
  - `config/services.php`
  - `.env`
  - `.env.example`
- Added Docker stack files:
  - `Dockerfile`
  - `docker-compose.yml`
  - `docker/nginx/default.conf`
- Added provider stubs:
  - `app/Services/Media/CloudinaryMediaService.php`
  - `app/Services/Domains/PsKzDomainService.php`
- Added manual-first domain onboarding flow:
  - `app/Http/Controllers/InternalDomainController.php`
  - `resources/views/internal/domain-onboarding.blade.php`
  - `app/Models/Tenant.php`
  - `app/Models/Domain.php`
  - `database/migrations/2026_07_16_184500_create_tenants_table.php`
  - `database/migrations/2026_07_16_184600_create_domains_table.php`
- Added domain procurement/transfer lifecycle fields and flow:
  - `database/migrations/2026_07_16_185000_add_procurement_fields_to_domains_table.php`
  - ownership model (`client_owned` or `platform_managed`)
  - registrar + order reference
  - transfer status (`na`, `pending`, `in_progress`, `completed`)

## Current behavior

- The generator form validates inputs and creates a metadata JSON object with:
  - `branding`
  - `contacts`
  - `seo`
  - `hero`
  - `products`
  - `categories`
  - `provisioning.demo_url`
- Metadata is saved to `storage/app/private/demo-metadata/*.json`
- App runs in Docker on `http://localhost:8080`
- Containerized Composer install completed successfully
- Database migrations were executed in container
- Demo generator now persists tenant + demo domain records
- Domain onboarding page allows attach + DNS verify for custom domains
- Domain onboarding page now tracks purchase + transfer-to-client lifecycle
- Integrated `stancl/tenancy` in single-database startup mode:
  - `config/tenancy.php` now uses `App\Models\Tenant` and `App\Models\Domain`
  - database bootstrapper is temporarily disabled until per-tenant DB provisioning is implemented
  - `routes/tenant.php` serves tenant-aware storefront placeholder by domain
  - `app/Providers/TenancyServiceProvider.php` registered in `bootstrap/providers.php`
- Added provisioning run tracking:
  - `tenant_provisioning_runs` table and `TenantProvisioningRun` model
  - `DemoProvisioningRunner` service executes tenant creation + demo domain attach with step statuses
- Added tenant catalog + storefront:
  - `categories` and `products` tables
  - `Category` and `Product` models
  - `Tenant\StorefrontController`
  - `resources/views/tenant/home.blade.php`
- Provisioning now seeds categories and products from metadata (with defaults fallback)
- Cloudinary service can now upload remote image URLs (used for branding logo when configured)
- Added tenant admin (domain-scoped):
  - `Tenant\Admin\CategoryController`
  - `Tenant\Admin\ProductController`
  - `Tenant\Admin\SettingsController`
  - `Tenant\Admin\OrderController`
  - views in `resources/views/tenant/admin/*`
  - routes under `/admin` in `routes/tenant.php`
- Product/settings forms now support image file upload to Cloudinary via `CloudinaryMediaService::uploadLocalFile()`
- Added checkout/order pipeline:
  - `orders` table + `Order` model
  - `Tenant\CheckoutController`
  - storefront checkout form with WhatsApp redirect link
- Added Mission Control payments (Kaspi manual flow):
  - `tenant_invoices` table + `TenantInvoice` model
  - `InternalPaymentController`
  - page `resources/views/internal/payments.blade.php`
  - routes under `/internal/payments*`
  - actions: issue invoice, mark paid, mark overdue
- Added deployment assets for Hoster.kz server setup:
  - `scripts/setup-server.sh` (one-command Docker setup)
  - `scripts/update-server.sh` (one-command safe update)
  - `docs/DEPLOY_HOSTER_KZ.md` (step-by-step deployment guide)

## Next implementation steps

1. Install tenancy package in Docker (`docker compose run --rm composer require stancl/tenancy`).
2. Add central/tenant domain mapping with PS.kz DNS onboarding flow.
3. Integrate Cloudinary media upload pipeline for products/logo.
4. Replace `template-preview` static file response with Blade-driven dynamic tenant storefront.
5. Connect generated metadata to queued provisioning jobs.
6. Add first entities and migrations: Tenant, Domain, Product, Category, Order.
