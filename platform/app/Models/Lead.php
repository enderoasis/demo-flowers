<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    protected $fillable = [
        'shop_name',
        'city',
        'phone',
        'whatsapp',
        'instagram',
        'source',
        'status',
        'demo_url',
        'demo_sent_at',
        'last_contact_at',
        'notes',
        'tenant_id',
    ];

    protected $casts = [
        'demo_sent_at' => 'datetime',
        'last_contact_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
