<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            if (!Schema::hasColumn('beritas', 'slug')) {
                $table->string('slug')->nullable()->after('judul');
            }
            if (!Schema::hasColumn('beritas', 'excerpt')) {
                $table->text('excerpt')->nullable()->after('isi');
            }
            if (!Schema::hasColumn('beritas', 'gambar')) {
                $table->string('gambar')->nullable()->after('excerpt');
            }
        });
    }

    public function down(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->dropColumn(['slug', 'excerpt', 'gambar']);
        });
    }
};
