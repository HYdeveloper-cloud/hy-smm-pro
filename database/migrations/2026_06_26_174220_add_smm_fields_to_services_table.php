<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {

            $table->string('type')->default('default');

            $table->decimal('price_per_1k', 10, 2)->default(0);

            $table->string('api_service_id')->nullable();

            $table->string('api_provider')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {

            $table->dropColumn([
                'type',
                'price_per_1k',
                'api_service_id',
                'api_provider'
            ]);

        });
    }
};