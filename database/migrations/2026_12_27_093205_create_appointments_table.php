<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->foreignId('specialist_id')->constrained()->restrictOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->decimal('price', 10, 2);
            $table->string('phone', 32);
            $table->text('comment')->nullable();
            $table->string('status', 20)->default('pending');
            $table->dateTime('cancelled_at')->nullable();
            $table->index(['specialist_id', 'starts_at', 'ends_at']);
            $table->index(['user_id', 'starts_at']);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE appointments ADD CONSTRAINT appointments_valid CHECK (starts_at < ends_at AND price >= 0 AND status IN ('pending', 'confirmed', 'completed', 'cancelled'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
