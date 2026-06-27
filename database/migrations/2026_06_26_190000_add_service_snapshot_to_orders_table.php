<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Service snapshot (so order remains complete even if service changes later)
            $table->string('service_name')->nullable();
            $table->string('service_category')->nullable();
            $table->text('service_description')->nullable();
            $table->decimal('service_rate', 10, 2)->nullable();
            $table->integer('service_min')->nullable();
            $table->integer('service_max')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'service_name',
                'service_category',
                'service_description',
                'service_rate',
                'service_min',
                'service_max',
            ]);
        });
    }
};

