<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantProvisioningRun extends Model
{
    protected $fillable = [
        'tenant_id',
        'shop_name',
        'slug',
        'status',
        'steps',
        'message',
    ];

    protected $casts = [
        'steps' => 'array',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
