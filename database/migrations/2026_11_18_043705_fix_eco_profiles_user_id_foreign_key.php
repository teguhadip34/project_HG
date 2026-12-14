<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('eco_profiles', 'user_id')) {
            Schema::table('eco_profiles', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->cascadeOnDelete();
            });
        }

        $foreignKeyExists = collect(Schema::getForeignKeys('eco_profiles'))
            ->contains(fn (array $key) => $key['columns'] === ['user_id']
                && $key['foreign_table'] === 'users');

        if (!$foreignKeyExists) {
            Schema::table('eco_profiles', function (Blueprint $table) {
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom atau foreign key
        // agar data pengguna tetap aman.
    }
};