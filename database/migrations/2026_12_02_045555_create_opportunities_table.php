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
    Schema::create('opportunities', function (Blueprint $table) {
        $table->id();
        $table->string('code', 20)->unique();
        $table->string('title');
        $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
        $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
        $table->string('service');
        $table->unsignedBigInteger('estimated_value')->default(0);
        $table->unsignedTinyInteger('probability')->default(50);
        $table->string('stage')->default('Kualifikasi');
        $table->enum('status', ['Terbuka', 'Menang', 'Kalah'])->default('Terbuka');
        $table->date('expected_close_date');
        $table->string('assigned_to');
        $table->string('lost_reason')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('opportunities');
}
};
