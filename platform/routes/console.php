<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\TenantInvoice;
use App\Models\User;
use App\Services\Media\CloudinaryMediaService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('demos:expire', function () {
    $expired = Tenant::query()
        ->where('status', 'demo')
        ->whereNotNull('demo_expires_at')
        ->where('demo_expires_at', '<', now())
        ->update(['status' => 'demo_expired']);

    $this->info("Demo expiry check complete. Expired tenants: {$expired}");
})->purpose('Expire demo tenants by demo_expires_at');

Artisan::command('billing:run-cycle', function () {
    $today = now()->startOfDay();
    $reminderBeforeDays = (int) config('billing.reminder_days_before_due', 2);
    $suspendAfterOverdueDays = (int) config('billing.suspend_after_overdue_days', 3);

    $reminders = 0;
    $overdue = 0;
    $suspended = 0;

    $toRemind = TenantInvoice::query()
        ->where('status', 'issued')
        ->whereDate('due_date', '>=', $today)
        ->whereDate('due_date', '<=', $today->copy()->addDays($reminderBeforeDays))
        ->get();

    foreach ($toRemind as $invoice) {
        $invoice->update([
            'reminders_count' => (int) $invoice->reminders_count + 1,
            'last_reminder_at' => now(),
            'payment_comment' => trim((string) ($invoice->payment_comment ?: '') . ' [auto reminder ' . now()->format('Y-m-d H:i') . ']'),
        ]);
        $reminders++;
    }

    $toOverdue = TenantInvoice::query()
        ->where('status', 'issued')
        ->whereDate('due_date', '<', $today)
        ->get();

    foreach ($toOverdue as $invoice) {
        $invoice->update([
            'status' => 'overdue',
            'overdue_marked_at' => now(),
        ]);
        $overdue++;
    }

    $toSuspend = TenantInvoice::query()
        ->with('tenant')
        ->where('status', 'overdue')
        ->whereDate('due_date', '<=', $today->copy()->subDays($suspendAfterOverdueDays))
        ->get();

    foreach ($toSuspend as $invoice) {
        if ($invoice->tenant && $invoice->tenant->status !== 'suspended') {
            $invoice->tenant->update(['status' => 'suspended']);
            $invoice->update(['suspended_at' => now()]);
            $suspended++;
        }
    }

    $this->info("Billing cycle complete. reminders={$reminders}, overdue={$overdue}, suspended={$suspended}");
})->purpose('Run billing reminders, overdue marking, and suspensions');

Artisan::command('cloudinary:inventory', function (CloudinaryMediaService $cloudinary) {
    $this->info('Cloudinary configured: ' . ($cloudinary->isConfigured() ? 'yes' : 'NO'));

    $productUrls = Product::query()
        ->whereNotNull('image_url')
        ->where('image_url', '!=', '')
        ->orderBy('tenant_id')
        ->get(['id', 'tenant_id', 'name', 'image_url']);

    $this->info('Product image URLs: ' . $productUrls->count());
    foreach ($productUrls as $product) {
        $host = parse_url((string) $product->image_url, PHP_URL_HOST) ?: 'invalid';
        $this->line("  product#{$product->id} tenant#{$product->tenant_id} [{$host}] {$product->image_url}");
    }

    $logoCount = 0;
    foreach (Tenant::query()->get(['id', 'slug', 'data']) as $tenant) {
        $logo = data_get($tenant->data, 'branding.logo_url');
        if (! filled($logo)) {
            continue;
        }
        $logoCount++;
        $host = parse_url((string) $logo, PHP_URL_HOST) ?: 'invalid';
        $this->line("  tenant#{$tenant->id} {$tenant->slug} logo [{$host}] {$logo}");
    }
    $this->info("Tenant logo URLs: {$logoCount}");

    return self::SUCCESS;
})->purpose('List Cloudinary-linked media URLs stored in the database');

Artisan::command('user:create {name} {email} {password} {role=tenant_admin} {tenantId?}', function (
    string $name,
    string $email,
    string $password,
    string $role,
    ?string $tenantId = null
) {
    if (! in_array($role, ['internal_admin', 'tenant_admin'], true)) {
        $this->error('Role must be internal_admin or tenant_admin.');
        return self::FAILURE;
    }

    if ($role === 'tenant_admin' && ! $tenantId) {
        $this->error('tenant_admin requires tenantId.');
        return self::FAILURE;
    }

    $user = User::query()->updateOrCreate(
        ['email' => $email],
        [
            'name' => $name,
            'password' => $password,
            'role' => $role,
            'tenant_id' => $role === 'tenant_admin' ? (int) $tenantId : null,
        ]
    );

    $this->info("User saved: #{$user->id}, role={$user->role}, tenant_id=" . ($user->tenant_id ?: 'null'));
    return self::SUCCESS;
})->purpose('Create or update internal/tenant admin user');

Artisan::command('admin:repair-login', function () {
  if (! app()->environment('local')) {
    $this->error('This command is only available when APP_ENV=local.');
    return self::FAILURE;
  }

  $email = env('INTERNAL_ADMIN_EMAIL', 'admin@demo-flowers.local');
  $password = env('INTERNAL_ADMIN_PASSWORD', 'password');

  $user = User::query()->updateOrCreate(
    ['email' => $email],
    [
      'name' => env('INTERNAL_ADMIN_NAME', 'Mission Control Admin'),
      'password' => $password,
      'role' => 'internal_admin',
      'tenant_id' => null,
    ]
  );

  $this->info('Internal admin reset.');
  $this->line("  Mission Control: http://localhost:8080/internal/login");
  $this->line("  Email: {$user->email}");
  $this->line("  Password: {$password}");
  $this->newLine();
  $this->line('Tenant shop admin (use the shop domain, not localhost):');

  $domains = \App\Models\Domain::query()->orderBy('id')->get();
  if ($domains->isEmpty()) {
    $this->warn('  No tenant domains in DB yet.');
  } else {
    foreach ($domains as $domain) {
      $this->line("  http://{$domain->domain}:8080/admin/login  (tenant #{$domain->tenant_id})");
    }
  }

  $this->newLine();
  $this->line('The same internal admin can also log into tenant /admin on those domains.');
  $this->newLine();
  $this->line('Create shop logins in Mission Control: /internal/shop-admins (Админы магазинов).');

  return self::SUCCESS;
})->purpose('Reset local internal admin password and print login URLs');
