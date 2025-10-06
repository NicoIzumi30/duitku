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
        Schema::create('debts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Nama hutang
            $table->decimal('amount', 15, 2); // Jumlah hutang
            $table->string('creditor'); // Pemberi pinjaman
            $table->date('date'); // Tanggal hutang
            $table->date('due_date')->nullable(); // Tanggal jatuh tempo
            $table->string('source')->nullable(); // Dana Masuk (Bank/Cash)
            $table->string('status')->default('ongoing'); // Status hutang: ongoing, paid
            $table->text('notes')->nullable();
            $table->text('photo')->nullable(); // Base64 encoded photo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debts');
    }
};
