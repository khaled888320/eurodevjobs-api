<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 2)->unique();
            $table->string('flag')->nullable();
            $table->string('currency')->default('EUR');
            $table->string('language');
            $table->decimal('avg_salary_min', 10, 2)->nullable();
            $table->decimal('avg_salary_max', 10, 2)->nullable();
            $table->boolean('visa_required')->default(false);
            $table->text('work_permit_info')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};