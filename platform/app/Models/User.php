<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

  /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'tenant_id',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tenant_id' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function isShopAdmin(): bool
    {
        return $this->role === 'tenant_admin';
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'mission-control') {
            return $this->role === 'internal_admin';
        }

        if ($panel->getId() === 'tenant') {
            if ($this->role === 'internal_admin') {
                return true;
            }

            if ($this->role !== 'tenant_admin') {
                return false;
            }

            $tenant = tenant();

            if ($tenant === null) {
                $tenantId = Domain::query()
                    ->where('domain', request()->getHost())
                    ->value('tenant_id');

                return $tenantId !== null
                    && (int) $this->tenant_id === (int) $tenantId;
            }

            return (int) $this->tenant_id === (int) $tenant->getTenantKey();
        }

        return false;
    }
}
