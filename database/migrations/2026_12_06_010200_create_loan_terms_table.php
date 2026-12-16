<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('loan_terms')) {
            return;
        }

        Schema::create('loan_terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_product_id')->constrained();
            $table->unsignedInteger('version');
            $table->unsignedInteger('rate_bps');
            $table->unsignedBigInteger('min_amount_kopecks');
            $table->unsignedBigInteger('max_amount_kopecks');
            $table->unsignedInteger('min_term_months');
            $table->unsignedInteger('max_term_months');
            $table->foreignId('published_by')->nullable()->constrained('users');
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['loan_product_id', 'version']);
        });
    }

    public function down(): void
    {
        throw new LogicException('Миграция может использовать существующие данные. Для отката восстановите резервную копию.');
    }
};
