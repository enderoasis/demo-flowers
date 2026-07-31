<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantInvoice extends Model
{
    protected $fillable = [
        'tenant_id',
        'period_from',
        'period_to',
        'amount_kzt',
        'status',
        'due_date',
        'issued_at',
        'paid_at',
        'kaspi_reference',
        'payment_comment',
        'reminders_count',
        'last_reminder_at',
        'overdue_marked_at',
        'suspended_at',
    ];

    protected $casts = [
        'period_from' => 'date',
        'period_to' => 'date',
        'due_date' => 'date',
        'issued_at' => 'datetime',
        'paid_at' => 'datetime',
        'last_reminder_at' => 'datetime',
        'overdue_marked_at' => 'datetime',
        'suspended_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
