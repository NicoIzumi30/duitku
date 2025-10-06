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
        Schema::create('accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Bank BCA, Bank Mandiri, Cash, etc.
            $table->string('type'); // bank, cash, e-wallet
            $table->string('account_number')->nullable(); // Nomor rekening jika bank
            $table->decimal('balance', 15, 2)->default(0);
            $table->string('icon')->nullable(); // Icon untuk UI
            $table->string('color')->default('#3b82f6'); // Warna untuk UI
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
