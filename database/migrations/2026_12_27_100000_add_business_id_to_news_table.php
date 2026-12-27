<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('ALTER TABLE news ADD COLUMN business_id INTEGER REFERENCES businesses(id) ON DELETE RESTRICT');

            return;
        }

        Schema::table('news', function (Blueprint $table) {
            $table->foreignId('business_id')->nullable()->constrained()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('ALTER TABLE news DROP COLUMN business_id');

            return;
        }

        Schema::table('news', function (Blueprint $table) {
            $table->dropConstrainedForeignId('business_id');
        });
    }
};
