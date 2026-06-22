<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jrp_asdir_quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_no')->nullable()->unique();

            $table->string('nama_instansi');
            $table->text('alamat_instansi')->nullable();
            $table->string('jenjang')->nullable();
            $table->string('no_telp_instansi')->nullable();

            $table->string('nama_pic');
            $table->string('jabatan_pic')->nullable();
            $table->string('no_telp_pic')->nullable();
            $table->string('email_pic')->nullable();
            $table->text('alamat_pic')->nullable();
            $table->text('keterangan')->nullable();

            $table->string('paket');
            $table->integer('periode_pertanggungan')->default(1);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->unsignedInteger('jumlah_tertanggung')->default(1);

            $table->unsignedBigInteger('premi_paket')->default(0);
            $table->unsignedBigInteger('premi_total')->default(0);

            $table->timestamp('saved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jrp_asdir_quotations');
    }
};