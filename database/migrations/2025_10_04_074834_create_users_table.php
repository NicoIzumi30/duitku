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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->date('birth_date')->nullable();
            $table->text('address')->nullable();
            $table->text('photo')->nullable(); // Base64 encoded photo
            $table->string('password');
            $table->boolean('has_completed_onboarding')->default(false);

            // Onboarding data fields
            $table->decimal('initial_balance', 15, 2)->default(0);
            $table->string('main_account')->nullable(); // Bank/Cash
            $table->decimal('monthly_income', 15, 2)->nullable();
            $table->decimal('monthly_expense', 15, 2)->nullable();
            $table->json('financial_goals')->nullable(); // Array of goals from onboarding

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
