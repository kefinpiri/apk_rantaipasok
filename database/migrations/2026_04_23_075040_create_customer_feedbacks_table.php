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
        Schema::create('customer_feedbacks', function (Blueprint $table) {

            $table->id();

            // Relasi customer
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            // Relasi penjualan
            $table->foreignId('sale_id')
                ->nullable()
                ->constrained('sales')
                ->nullOnDelete();

            // User/admin yang menangani feedback
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Jenis feedback
            $table->enum('type', [
                'complaint',
                'suggestion',
                'compliment',
                'inquiry'
            ]);

            // Judul feedback
            $table->string('subject', 150);

            // Isi feedback
            $table->text('message');

            // Prioritas feedback
            $table->enum('priority', [
                'low',
                'medium',
                'high'
            ])->default('medium');

            // Status feedback
            $table->enum('status', [
                'open',
                'in_progress',
                'resolved',
                'closed'
            ])->default('open');

            // Balasan admin
            $table->text('response')->nullable();

            // Tanggal respon
            $table->timestamp('responded_at')->nullable();

            // Rating customer
            $table->integer('rating')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_feedbacks');
    }
};
