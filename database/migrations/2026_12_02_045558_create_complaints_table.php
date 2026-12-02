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
    Schema::create('complaints', function (Blueprint $table) {
        $table->id();
        $table->string('code', 20)->unique();
        $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
        $table->string('subject');
        $table->string('category');
        $table->enum('priority', ['Rendah', 'Sedang', 'Tinggi'])->default('Sedang');
        $table->enum('status', ['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup'])->default('Terbuka');
        $table->text('description');
        $table->text('resolution_note')->nullable();
        $table->string('assigned_to');
        $table->dateTime('reported_at');
        $table->dateTime('resolved_at')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('complaints');
}
};
