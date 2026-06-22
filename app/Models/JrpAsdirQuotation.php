<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JrpAsdirQuotation extends Model
{
    protected $table = 'jrp_asdir_quotations';

    protected $fillable = [
        'quotation_no',
        'nama_instansi',
        'alamat_instansi',
        'jenjang',
        'no_telp_instansi',
        'nama_pic',
        'jabatan_pic',
        'alamat_pic',
        'no_telp_pic',
        'email_pic',
        'keterangan',
        'paket',
        'periode_pertanggungan',
        'tanggal_mulai',
        'tanggal_selesai',
        'jumlah_tertanggung',
        'premi_paket',
        'premi_total',
        'saved_at',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'saved_at' => 'datetime',
    ];
}