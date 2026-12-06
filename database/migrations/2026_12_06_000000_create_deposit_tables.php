<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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

        if ($existing === []) {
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

            if (DB::getDriverName() === 'mysql' || DB::getDriverName() === 'mariadb') {
                DB::statement("ALTER TABLE users ADD CHECK (phone REGEXP '^[+]7[0-9]{10}$'), ADD CHECK (CHAR_LENGTH(TRIM(full_name)) > 0), ADD CHECK (role IN ('CLIENT', 'EMPLOYEE'))");
                DB::statement('ALTER TABLE deposit_terms ADD CHECK (version >= 1), ADD CHECK (rate_bps BETWEEN 0 AND 10000), ADD CHECK (min_amount_kopecks >= 1 AND max_amount_kopecks BETWEEN min_amount_kopecks AND 1000000000), ADD CHECK (min_term_months >= 1 AND max_term_months BETWEEN min_term_months AND 36)');
                DB::statement('ALTER TABLE applications ADD CHECK (amount_kopecks BETWEEN 1 AND 1000000000), ADD CHECK (term_months BETWEEN 1 AND 36), ADD CHECK (income_kopecks <= 3000000000), ADD CHECK (total_kopecks = amount_kopecks + income_kopecks)');
                DB::statement("ALTER TABLE application_status_events ADD CHECK (status IN ('NEW', 'IN_WORK', 'APPROVED', 'REJECTED', 'CANCELLED')), ADD CHECK (status <> 'REJECTED' OR COALESCE(CHAR_LENGTH(TRIM(reason)), 0) > 0)");
            }
        }

        if (! Schema::hasView('v_applications_current')) {
            $security = in_array(DB::getDriverName(), ['mysql', 'mariadb'], true) ? 'SQL SECURITY INVOKER ' : '';
            DB::statement("CREATE {$security}VIEW v_applications_current AS
                SELECT a.*, t.deposit_id, t.version AS terms_version, t.rate_bps,
                    (SELECT e.status FROM application_status_events e
                        WHERE e.application_id = a.id ORDER BY e.id DESC LIMIT 1) AS status,
                    (SELECT e.actor_user_id FROM application_status_events e
                        WHERE e.application_id = a.id AND e.status = 'IN_WORK'
                        ORDER BY e.id DESC LIMIT 1) AS employee_id
                FROM applications a JOIN deposit_terms t ON t.id = a.terms_id");
        }

        $deposit = DB::table('deposits')->where('code', 'standard')->first();
        if (! $deposit) {
            $id = DB::table('deposits')->insertGetId(['code' => 'standard', 'name' => 'Стандартный вклад']);
            DB::table('deposit_terms')->insert([
                'deposit_id' => $id,
                'version' => 1,
                'rate_bps' => 1500,
                'min_amount_kopecks' => 100000,
                'max_amount_kopecks' => 1000000000,
                'min_term_months' => 1,
                'max_term_months' => 36,
            ]);
        }
    }

    public function down(): void
    {
        throw new LogicException('Исходные таблицы могут содержать импортированные данные. Для отката восстановите резервную копию.');
    }
};
