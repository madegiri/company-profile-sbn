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
        Schema::create('company_branches', function (Blueprint $table) {
            $table->id();
            $table->string('branch_name');
            $table->text('branch_address')->nullable();
            $table->string('branch_phone')->nullable();
            $table->string('branch_pic_name')->nullable();
            $table->string('branch_pic_position')->nullable();
            $table->string('branch_email')->nullable();
            $table->string('branch_map_link')->nullable();
            $table->string('branch_photo')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_branches');
    }
};
