<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jp_astor_quotations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('quotation_no', 50)->nullable()->unique();

            $table->string('nama_tertanggung');
            $table->string('nama_stnk')->nullable();
            $table->text('alamat_tertanggung')->nullable();
            $table->text('alamat_stnk')->nullable();
            $table->string('no_ktp', 16)->nullable();
            $table->string('no_sim', 14)->nullable();
            $table->string('no_hp', 13)->nullable();
            $table->string('email', 30)->nullable();

            $table->string('jenis_kendaraan', 100);
            $table->string('merek_tipe', 50)->nullable();
            $table->string('no_polisi', 20)->nullable();
            $table->unsignedSmallInteger('tahun_pembuatan')->nullable();
            $table->string('no_rangka', 30)->nullable();
            $table->string('no_mesin', 30)->nullable();
            $table->unsignedTinyInteger('jumlah_tempat_duduk')->nullable();
            $table->decimal('daya_angkut', 10, 2)->nullable();

            $table->string('jenis_pertanggungan', 20);
            $table->unsignedTinyInteger('wilayah');
            $table->decimal('uang_pertanggungan', 18, 2);

            $table->unsignedTinyInteger('periode_pertanggungan')->default(12);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();

            $table->boolean('mou')->default(false);
            $table->boolean('pakai_rate_rekomendasi')->default(false);
            $table->boolean('pakai_rate_tengah')->default(false);
            $table->boolean('pakai_rate_atas')->default(false);

            $table->unsignedTinyInteger('usia_kendaraan')->nullable();
            $table->unsignedTinyInteger('usia_pengemudi')->nullable();

            $table->string('penggunaan_kendaraan', 50)->nullable();
            $table->string('kondisi_kendaraan', 50)->nullable();

            $table->decimal('rate_rekomendasi_bawah', 12, 6)->default(0);
            $table->decimal('rate_rekomendasi_atas', 12, 6)->default(0);
            $table->decimal('rate_tengah', 12, 6)->default(0);
            $table->decimal('rate_input', 12, 6)->nullable();
            $table->decimal('rate_dasar', 12, 6)->default(0);
            $table->decimal('faktor_risiko_persen', 8, 4)->default(0);
            $table->decimal('rate_akhir', 12, 6)->default(0);

            $table->string('perlengkapan_tambahan', 50)->nullable();
            $table->decimal('harga_perlengkapan_tambahan', 18, 2)->default(0);

            $table->json('perluasan_jaminan')->nullable()->default(DB::raw('(JSON_ARRAY())'));
            $table->json('perluasan_detail')->nullable()->default(DB::raw('(JSON_ARRAY())'));
            $table->json('perluasan')->nullable();

            $table->decimal('diskon_persen', 5, 2)->default(0);
            $table->enum('riwayat_klaim', ['tidak', 'ada'])->default('tidak');
            $table->decimal('biaya_riwayat_klaim', 18, 2)->default(0);

            $table->decimal('premi_pokok', 18, 2)->default(0);
            $table->decimal('premi_perluasan', 18, 2)->default(0);
            $table->decimal('loading', 18, 2)->default(0);
            $table->decimal('diskon', 18, 2)->default(0);
            $table->decimal('biaya_materai', 18, 2)->default(10000);
            $table->decimal('biaya_polis', 18, 2)->default(50000);
            $table->decimal('premi_akhir', 18, 2)->default(0);

            $table->dateTime('calculated_at')->nullable();
            $table->dateTime('saved_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'quotation_no'], 'japq_user_quo_idx');
            $table->index('created_at', 'japq_created_idx');
            $table->index(['jenis_pertanggungan', 'wilayah'], 'jpastor_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jp_astor_quotations');
    }
};