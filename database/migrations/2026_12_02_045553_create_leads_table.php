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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('interested_service');
            $table->string('source');
            $table->unsignedBigInteger('estimated_value')->default(0);
            $table->string('status')->default('Baru');
            $table->string('assigned_to');
            $table->date('last_contact_at')->nullable();
            $table->date('next_follow_up_at')->nullable();
            $table->foreignId('converted_customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
