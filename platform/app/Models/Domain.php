<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Stancl\Tenancy\Database\Models\Domain as BaseDomain;

class Domain extends BaseDomain
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'domain',
        'type',
        'ownership_model',
        'registrar',
        'registrar_order_ref',
        'status',
        'transfer_status',
        'transfer_notes',
        'expected_ip',
        'resolved_ip',
        'dns_verified_at',
        'last_checked_at',
    ];

    protected $casts = [
        'dns_verified_at' => 'datetime',
        'last_checked_at' => 'datetime',
    ];
}
