<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // If the table exists (from a broken/partial migration), don't fail.
        if (Schema::hasTable('api_providers')) {
            Schema::table('api_providers', function (Blueprint $table) {
                if (!Schema::hasColumn('api_providers', 'name')) {
                    $table->string('name')->after('id');
                }
                if (!Schema::hasColumn('api_providers', 'base_url')) {
                    $table->string('base_url')->nullable()->after('name');
                }
                if (!Schema::hasColumn('api_providers', 'api_key')) {
                    $table->text('api_key')->nullable()->after('base_url');
                }
                if (!Schema::hasColumn('api_providers', 'status')) {
                    $table->boolean('status')->default(1)->after('api_key');
                }
            });

            return;
        }

        Schema::create('api_providers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('base_url');
            $table->text('api_key');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_providers');
    }
};

