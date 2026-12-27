<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_intervals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('specialist_id')->constrained()->restrictOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->index(['specialist_id', 'starts_at']);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE work_intervals ADD CONSTRAINT work_intervals_valid CHECK (starts_at < ends_at)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('work_intervals');
    }
};
