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
    Schema::create('activities', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('opportunity_id')->nullable()->constrained()->nullOnDelete();
        $table->string('related_name');
        $table->string('type');
        $table->text('description');
        $table->dateTime('activity_date');
        $table->string('created_by');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('activities');
}
};
