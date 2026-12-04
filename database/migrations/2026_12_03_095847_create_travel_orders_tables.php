<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travel_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('staff_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('staff_name', 150);
            $table->string('position', 120);
            $table->date('travel_date');
            $table->text('purpose');
            $table->string('division', 120)->nullable();
            $table->string('destination', 255)->nullable();
            $table->string('status', 40)->default('Dibuat');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('created_by_name', 150);
            $table->timestamps();

            $table->index(['travel_date', 'status']);
        });

        Schema::create('travel_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_order_id')->constrained('travel_orders')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('customer_name', 200);
            $table->string('division', 120)->nullable();
            $table->string('destination', 255)->nullable();
            $table->boolean('is_urgent')->default(false);
            $table->timestamps();

            $table->index(['travel_order_id', 'is_urgent']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travel_order_items');
        Schema::dropIfExists('travel_orders');
    }
};
