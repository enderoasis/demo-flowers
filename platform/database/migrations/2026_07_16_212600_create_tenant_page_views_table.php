<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_page_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('path', 120);
            $table->date('view_date');
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
            $table->unique(['tenant_id', 'path', 'view_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_page_views');
    }
};
