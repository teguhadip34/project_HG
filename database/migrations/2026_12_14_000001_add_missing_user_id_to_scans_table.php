<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('scans', 'user_id')) {
            return;
        }

        Schema::table('scans', function (Blueprint $table) {
            // Existing scans have no reliable owner.
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        // Keep ownership data, including columns created by the original migration.
    }
};
