<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jp_aspri_quotations', function (Blueprint $table) {
            $table->string('jabatan_posisi', 255)->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('jp_aspri_quotations', function (Blueprint $table) {
            $table->dropColumn('jabatan_posisi');
        });
    }
};