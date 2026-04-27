<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->string('customer_name');
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('service_title');
            $table->date('date');
            $table->string('day', 10);
            $table->string('slot', 20);
            $table->string('status')->default('pending');
            $table->foreignId('assigned_staff_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['date', 'slot']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
