<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasFactory, HasDatabase, HasDomains;

    protected $fillable = [
        'name',
        'slug',
        'city',
        'phone',
        'status',
        'metadata_path',
        'demo_url',
        'demo_expires_at',
        'lead_id',
    ];

    public function invoices(): HasMany
    {
        return $this->hasMany(TenantInvoice::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function isDemoStorefront(): bool
    {
        return ($this->status ?? '') === 'demo';
    }

    protected $casts = [
        'demo_expires_at' => 'datetime',
    ];

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'name',
            'slug',
            'city',
            'phone',
            'status',
            'metadata_path',
            'demo_url',
            'demo_expires_at',
            'lead_id',
            'created_at',
            'updated_at',
            'data',
        ];
    }
}
