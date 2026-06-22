<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jp_aspri_quotations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('quotation_no', 50)->nullable()->unique();

            $table->string('nama_tertanggung');
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->unsignedTinyInteger('usia_tertanggung')->nullable();
            $table->string('jenis_kelamin', 10)->nullable();
            $table->string('no_ktp', 16)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('alamat')->nullable();

            $table->string('jenis_produk', 20)->default('paket');
            $table->string('kelas_risiko', 5)->nullable();
            $table->string('paket_group', 50)->nullable();
            $table->string('paket_key', 50)->nullable();
            $table->string('paket_nama', 100)->nullable();

            $table->unsignedTinyInteger('periode_pertanggungan')->default(12);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();

            $table->decimal('jaminan_a', 18, 2)->nullable()->default(0);
            $table->decimal('jaminan_b', 18, 2)->nullable()->default(0);
            $table->decimal('jaminan_c', 18, 2)->nullable()->default(0);
            $table->decimal('rawat_inap', 18, 2)->nullable()->default(0);
            $table->decimal('evakuasi', 18, 2)->nullable()->default(0);

            $table->decimal('rate_a', 12, 6)->default(0);
            $table->decimal('rate_b', 12, 6)->default(0);
            $table->decimal('rate_c', 12, 6)->default(0);
            $table->decimal('rate_rawat_inap', 12, 6)->default(0);
            $table->decimal('rate_evakuasi', 12, 6)->default(0);

            $table->decimal('premi_pokok', 18, 2)->default(0);
            $table->decimal('premi_custom_total', 18, 2)->default(0);
            $table->decimal('premi_total_benefit', 18, 2)->default(0);
            $table->decimal('loading', 18, 2)->default(0);
            $table->decimal('diskon_persen', 5, 2)->default(0);
            $table->decimal('diskon', 18, 2)->default(0);

            $table->decimal('biaya_materai', 18, 2)->default(10000);
            $table->decimal('premi_akhir', 18, 2)->default(0);

            $table->json('selected_benefits')->nullable();
            $table->json('calculation_meta')->nullable();

            $table->dateTime('calculated_at')->nullable();
            $table->dateTime('saved_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'quotation_no'], 'jpaspri_user_quo_idx');
            $table->index('created_at', 'jpaspri_created_idx');
            $table->index(['jenis_produk', 'kelas_risiko'], 'jpaspri_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jp_aspri_quotations');
    }
};