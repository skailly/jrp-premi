<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JpAspriQuotationItem extends Model
{
    use HasFactory;

    protected $table = 'jp_aspri_quotation_items';

    protected $fillable = [
        'quotation_id',
        'benefit_code',
        'benefit_name',
        'sum_insured',
        'rate_per_mille',
        'premium',
        'is_selected',
    ];

    protected $casts = [
        'sum_insured' => 'decimal:2',
        'rate_per_mille' => 'decimal:6',
        'premium' => 'decimal:2',
        'is_selected' => 'boolean',
    ];

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(JpAspriQuotation::class, 'quotation_id');
    }
}