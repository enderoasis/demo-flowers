<?php

namespace App\Filament\Shared\Concerns;

use App\Filament\Shared\Support\ShopAdminLoginUrl;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;

trait IssuesShopAdminCredentials
{
    protected ?string $issuedPassword = null;

    protected function assignShopAdminRole(array $data): array
    {
        $data['role'] = 'tenant_admin';
        $this->issuedPassword = $data['password'] ?? null;

        return $data;
    }

    protected function notifyShopAdminCredentials(User $user): void
    {
        if (! filled($this->issuedPassword)) {
            return;
        }

        $user->loadMissing('tenant.domains');
        $loginUrl = ShopAdminLoginUrl::forTenant($user->tenant);

        Notification::make()
            ->title('Данные для входа в админку магазина')
            ->body("Email: {$user->email}\nПароль: {$this->issuedPassword}\nURL: {$loginUrl}")
            ->success()
            ->persistent()
            ->send();
    }

    public static function regeneratePasswordAndNotify(User $user): string
    {
        $plain = Str::password(12, symbols: false);
        $user->update(['password' => $plain]);

        $user->loadMissing('tenant');
        $loginUrl = ShopAdminLoginUrl::forTenant($user->tenant);

        Notification::make()
            ->title('Новый пароль')
            ->body("Email: {$user->email}\nПароль: {$plain}\nURL: {$loginUrl}")
            ->success()
            ->persistent()
            ->send();

        return $plain;
    }
}
