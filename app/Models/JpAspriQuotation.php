<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JpAspriQuotation extends Model
{
    use HasFactory;

    protected $table = 'jp_aspri_quotations';

    protected $fillable = [
        'user_id',
        'quotation_no',
        'nama_tertanggung',
        'tempat_lahir',
        'tgl_lahir',
        'usia_tertanggung',
        'jenis_kelamin',
        'no_ktp',
        'no_hp',
        'email',
        'alamat',
        'jenis_produk',
        'kelas_risiko',
        'jabatan_posisi',
        'paket_group',
        'paket_key',
        'paket_nama',
        'periode_pertanggungan',
        'tanggal_mulai',
        'tanggal_selesai',
        'jaminan_a',
        'jaminan_b',
        'jaminan_c',
        'rawat_inap',
        'evakuasi',
        'rate_a',
        'rate_b',
        'rate_c',
        'rate_rawat_inap',
        'rate_evakuasi',
        'premi_pokok',
        'premi_custom_total',
        'premi_total_benefit',
        'loading',
        'diskon_persen',
        'diskon',
        'biaya_materai',
        'premi_akhir',
        'selected_benefits',
        'calculation_meta',
        'calculated_at',
        'saved_at',
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'calculated_at' => 'datetime',
        'saved_at' => 'datetime',
        'selected_benefits' => 'array',
        'calculation_meta' => 'array',
        'periode_pertanggungan' => 'integer',
        'usia_tertanggung' => 'integer',
        'jaminan_a' => 'decimal:2',
        'jaminan_b' => 'decimal:2',
        'jaminan_c' => 'decimal:2',
        'rawat_inap' => 'decimal:2',
        'evakuasi' => 'decimal:2',
        'rate_a' => 'decimal:6',
        'rate_b' => 'decimal:6',
        'rate_c' => 'decimal:6',
        'rate_rawat_inap' => 'decimal:6',
        'rate_evakuasi' => 'decimal:6',
        'premi_pokok' => 'decimal:2',
        'premi_custom_total' => 'decimal:2',
        'premi_total_benefit' => 'decimal:2',
        'loading' => 'decimal:2',
        'diskon_persen' => 'decimal:2',
        'diskon' => 'decimal:2',
        'biaya_materai' => 'decimal:2',
        'premi_akhir' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(JpAspriQuotationItem::class, 'quotation_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}