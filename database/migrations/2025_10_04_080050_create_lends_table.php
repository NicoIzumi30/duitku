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
        Schema::create('lends', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Nama piutang
            $table->decimal('amount', 15, 2); // Jumlah piutang
            $table->string('borrower'); // Peminjam
            $table->date('date'); // Tanggal piutang
            $table->string('source')->nullable(); // Dana Keluar (Bank/Cash)
            $table->string('status')->default('ongoing'); // Status piutang: ongoing, returned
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
        Schema::dropIfExists('lends');
    }
};
