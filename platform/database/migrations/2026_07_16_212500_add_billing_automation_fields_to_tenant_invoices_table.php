<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenant_invoices', function (Blueprint $table) {
            $table->unsignedInteger('reminders_count')->default(0)->after('payment_comment');
            $table->timestamp('last_reminder_at')->nullable()->after('reminders_count');
            $table->timestamp('overdue_marked_at')->nullable()->after('last_reminder_at');
            $table->timestamp('suspended_at')->nullable()->after('overdue_marked_at');
        });
    }

    public function down(): void
    {
        Schema::table('tenant_invoices', function (Blueprint $table) {
            $table->dropColumn([
                'reminders_count',
                'last_reminder_at',
                'overdue_marked_at',
                'suspended_at',
            ]);
        });
    }
};
