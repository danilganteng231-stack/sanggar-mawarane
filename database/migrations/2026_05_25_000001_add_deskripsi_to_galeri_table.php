<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('galeris') && ! Schema::hasColumn('galeris', 'deskripsi')) {
            Schema::table('galeris', function (Blueprint $table) {
                $table->text('deskripsi')->nullable()->after('judul');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('galeris') && Schema::hasColumn('galeris', 'deskripsi')) {
            Schema::table('galeris', function (Blueprint $table) {
                $table->dropColumn('deskripsi');
            });
        }
    }
};
