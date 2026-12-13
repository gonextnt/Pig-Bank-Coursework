<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['users', 'deposits', 'deposit_terms', 'applications', 'application_status_events'];
        $existing = array_filter($tables, fn (string $table) => Schema::hasTable($table));

        if ($existing !== [] && count($existing) !== count($tables)) {
            throw new RuntimeException('Обнаружена неполная схема Pig Bank. Проверьте таблицы перед миграцией.');
        }

        if ($existing !== []) {
            return;
        }

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('phone', 12)->unique();
            $table->string('full_name', 120);
            $table->string('role', 20);
            $table->string('code_hash');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name', 120);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('deposit_terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deposit_id')->constrained();
            $table->unsignedInteger('version');
            $table->unsignedInteger('rate_bps');
            $table->unsignedBigInteger('min_amount_kopecks');
            $table->unsignedBigInteger('max_amount_kopecks');
            $table->unsignedInteger('min_term_months');
            $table->unsignedInteger('max_term_months');
            $table->foreignId('published_by')->nullable()->constrained('users');
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['deposit_id', 'version']);
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('terms_id')->constrained('deposit_terms');
            $table->unsignedBigInteger('amount_kopecks');
            $table->unsignedInteger('term_months');
            $table->unsignedBigInteger('income_kopecks');
            $table->unsignedBigInteger('total_kopecks');
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'id']);
        });

        Schema::create('application_status_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained();
            $table->foreignId('actor_user_id')->constrained('users');
            $table->string('status', 20);
            $table->string('reason', 500)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['application_id', 'id']);
        });
    }

    public function down(): void
    {
        throw new LogicException('Исходные таблицы могут содержать импортированные данные. Для отката восстановите резервную копию.');
    }
};
