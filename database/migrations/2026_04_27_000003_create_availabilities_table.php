<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('availabilities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('users')->cascadeOnDelete();
            $table->string('day', 10);
            $table->string('slot', 20);
            $table->timestamps();
            $table->unique(['staff_id', 'day', 'slot']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availabilities');
    }
};
