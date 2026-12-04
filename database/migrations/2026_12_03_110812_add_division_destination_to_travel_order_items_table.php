<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('travel_order_items')) {
            Schema::table('travel_order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('travel_order_items', 'division')) {
                    $table->string('division', 120)->nullable()->after('customer_name');
                }
                if (!Schema::hasColumn('travel_order_items', 'destination')) {
                    $table->string('destination', 255)->nullable()->after('division');
                }
                if(!Schema::hasColumn('travel_order_items', 'customer_id')) {
                    $table->foreignId('customer_id')->nullable()->after('customer_name')->constrained('customers')->nullOnDelete();
                }
                if(!Schema::hasColumn('travel_order_items','info')) {
                    $table->text('info')->nullable()->after('destination');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('travel_order_items')) {
            Schema::table('travel_order_items', function (Blueprint $table) {
                if (Schema::hasColumn('travel_order_items', 'destination')) {
                    $table->dropColumn('destination');
                }
                if (Schema::hasColumn('travel_order_items', 'division')) {
                    $table->dropColumn('division');
                }
                if (Schema::hasColumn('travel_order_items', 'customer_id')) {
                    $table->dropColumn('customer_id');
                }
                if (Schema::hasColumn('travel_order_items', 'info')) {
                    $table->dropColumn('info');
                }
            });
        }
    }
};
