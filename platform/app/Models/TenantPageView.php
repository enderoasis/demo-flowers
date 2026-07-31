<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantPageView extends Model
{
    protected $fillable = [
        'tenant_id',
        'path',
        'view_date',
        'views',
    ];

    protected $casts = [
        'view_date' => 'date',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
