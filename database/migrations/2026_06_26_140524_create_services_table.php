<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('category'); // Instagram, TikTok, YouTube
        $table->text('description')->nullable();
        $table->decimal('rate', 10, 2); // price per 1000
        $table->integer('min')->default(10);
        $table->integer('max')->default(10000);
        $table->boolean('status')->default(1); // active/inactive
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
