<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('domains', function (Blueprint $table) {
            $table->string('ownership_model')->default('client_owned')->after('type');
            $table->string('registrar')->nullable()->after('ownership_model');
            $table->string('registrar_order_ref')->nullable()->after('registrar');
            $table->string('transfer_status')->default('na')->after('status');
            $table->text('transfer_notes')->nullable()->after('transfer_status');
        });
    }

    public function down(): void
    {
        Schema::table('domains', function (Blueprint $table) {
            $table->dropColumn([
                'ownership_model',
                'registrar',
                'registrar_order_ref',
                'transfer_status',
                'transfer_notes',
            ]);
        });
    }
};
