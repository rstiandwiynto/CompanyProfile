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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category', 30)->index();
            $table->string('category_label', 80);
            $table->unsignedInteger('price');
            $table->string('badge', 50)->nullable();
            $table->boolean('is_hot')->default(false);
            $table->string('image')->nullable();
            $table->string('art_type', 30)->default('bun');
            $table->text('description');
            $table->string('aroma', 160)->nullable();
            $table->string('texture', 160)->nullable();
            $table->string('pairing', 160)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
