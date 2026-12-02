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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->enum('type', ['Perusahaan', 'Perorangan', 'Lembaga'])->default('Perusahaan');
            $table->string('primary_contact');
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('identity_number', 50);
            $table->string('category');
            $table->enum('status', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->string('city')->nullable();
            $table->text('address');
            $table->date('registered_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
