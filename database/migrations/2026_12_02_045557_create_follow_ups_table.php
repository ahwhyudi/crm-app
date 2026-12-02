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
    Schema::create('follow_ups', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('opportunity_id')->nullable()->constrained()->nullOnDelete();
        $table->string('related_name');
        $table->string('subject');
        $table->string('type');
        $table->enum('priority', ['Rendah', 'Sedang', 'Tinggi'])->default('Sedang');
        $table->enum('status', ['Tertunda', 'Selesai'])->default('Tertunda');
        $table->dateTime('scheduled_at');
        $table->string('assigned_to');
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('follow_ups');
}
};
