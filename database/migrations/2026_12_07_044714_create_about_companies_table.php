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
        Schema::create('about_companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('company_logo')->nullable();
            $table->json('company_gallery')->nullable();
            $table->text('company_history')->nullable();
            $table->json('company_achievements')->nullable();
            $table->text('company_vision')->nullable();
            $table->text('company_mission')->nullable();
            $table->text('company_value')->nullable();
            $table->json('company_employees')->nullable();
            $table->json('company_contact')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_companies');
    }
};
