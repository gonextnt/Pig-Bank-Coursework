<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['loan_products', 'loan_terms', 'loan_applications', 'loan_status_events'];
        $existing = array_filter($tables, fn (string $table) => Schema::hasTable($table));
        $hasSegment = Schema::hasColumn('deposits', 'segment');

        if ($hasSegment && count($existing) === count($tables)) {
            return;
        }

        if ($hasSegment || $existing !== []) {
            throw new RuntimeException('Обнаружена неполная кредитная схема Pig Bank. Проверьте таблицы перед миграцией.');
        }

        Schema::table('deposits', function (Blueprint $table) {
            $table->string('segment', 16)->default('PERSONAL');
        });

        Schema::create('loan_products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name', 120);
            $table->string('segment', 16);
            $table->timestamp('created_at')->useCurrent();
        });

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

        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('terms_id')->constrained('loan_terms');
            $table->unsignedBigInteger('amount_kopecks');
            $table->unsignedInteger('term_months');
            $table->unsignedBigInteger('payment_kopecks');
            $table->unsignedBigInteger('total_kopecks');
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'id']);
        });

        Schema::create('loan_status_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('loan_applications');
            $table->foreignId('actor_user_id')->constrained('users');
            $table->string('status', 20);
            $table->string('reason', 500)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['application_id', 'id']);
        });
    }

    public function down(): void
    {
        throw new LogicException('Миграция добавляет рабочие продукты и заявки. Для отката восстановите резервную копию.');
    }
};
