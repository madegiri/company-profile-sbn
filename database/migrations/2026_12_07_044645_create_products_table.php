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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_category_id')->constrained('product_categories')->restrictOnDelete();
            $table->string('slug')->unique();
            $table->string('product_thumbnail')->nullable();
            $table->string('product_name')->unique();
            $table->text('product_desc')->nullable();
            $table->string('rim_size')->nullable();
            $table->string('aspect_ratio')->nullable();
            $table->string('section_width')->nullable();
            $table->string('speed_rating')->nullable();
            $table->json('product_specifications')->nullable();
            $table->text('product_features')->nullable();
            $table->text('product_benefits')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
