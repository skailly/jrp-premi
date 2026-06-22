<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jp_aspri_quotation_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quotation_id')
                ->constrained('jp_aspri_quotations')
                ->cascadeOnDelete();

            $table->string('benefit_code', 10);
            $table->string('benefit_name');
            $table->decimal('sum_insured', 18, 2)->default(0);
            $table->decimal('rate_per_mille', 12, 6)->default(0);
            $table->decimal('premium', 18, 2)->default(0);
            $table->boolean('is_selected')->default(true);

            $table->timestamps();

            $table->index(['quotation_id', 'benefit_code'], 'jpaspri_item_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jp_aspri_quotation_items');
    }
};