<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

        $mysql = in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
        if ($mysql) {
            DB::statement("ALTER TABLE deposits ADD CONSTRAINT deposits_segment_check CHECK (segment IN ('PERSONAL', 'BUSINESS'))");
            DB::statement("ALTER TABLE loan_products ADD CHECK (segment IN ('PERSONAL', 'BUSINESS'))");
            DB::statement('ALTER TABLE loan_terms ADD CHECK (version >= 1), ADD CHECK (rate_bps BETWEEN 0 AND 10000), ADD CHECK (min_amount_kopecks >= 1 AND max_amount_kopecks BETWEEN min_amount_kopecks AND 1000000000), ADD CHECK (min_term_months >= 1 AND max_term_months BETWEEN min_term_months AND 36)');
            DB::statement('ALTER TABLE loan_applications ADD CHECK (amount_kopecks BETWEEN 1 AND 1000000000), ADD CHECK (term_months BETWEEN 1 AND 36), ADD CHECK (payment_kopecks >= 1), ADD CHECK (total_kopecks >= amount_kopecks)');
            DB::statement("ALTER TABLE loan_status_events ADD CHECK (status IN ('NEW', 'IN_WORK', 'APPROVED', 'REJECTED', 'CANCELLED')), ADD CHECK (status <> 'REJECTED' OR COALESCE(CHAR_LENGTH(TRIM(reason)), 0) > 0)");
        }

        $security = $mysql ? 'SQL SECURITY INVOKER ' : '';
        DB::statement("CREATE {$security}VIEW v_loan_applications_current AS
            SELECT a.*, t.loan_product_id, t.version AS terms_version, t.rate_bps,
                (SELECT e.status FROM loan_status_events e
                    WHERE e.application_id = a.id ORDER BY e.id DESC LIMIT 1) AS status,
                (SELECT e.actor_user_id FROM loan_status_events e
                    WHERE e.application_id = a.id AND e.status = 'IN_WORK'
                    ORDER BY e.id DESC LIMIT 1) AS employee_id
            FROM loan_applications a JOIN loan_terms t ON t.id = a.terms_id");

        $limits = [
            'version' => 1,
            'min_amount_kopecks' => 100000,
            'max_amount_kopecks' => 1000000000,
            'min_term_months' => 1,
            'max_term_months' => 36,
        ];
        $businessDeposit = DB::table('deposits')->insertGetId([
            'code' => 'business', 'name' => 'Вклад для бизнеса', 'segment' => 'BUSINESS',
        ]);
        DB::table('deposit_terms')->insert($limits + ['deposit_id' => $businessDeposit, 'rate_bps' => 850]);

        foreach ([
            ['personal', 'Кредит для частных лиц', 'PERSONAL', 1900],
            ['business', 'Кредит для бизнеса', 'BUSINESS', 1700],
        ] as [$code, $name, $segment, $rate]) {
            $product = DB::table('loan_products')->insertGetId(compact('code', 'name', 'segment'));
            DB::table('loan_terms')->insert($limits + ['loan_product_id' => $product, 'rate_bps' => $rate]);
        }
    }

    public function down(): void
    {
        throw new LogicException('Миграция добавляет рабочие продукты и заявки. Для отката восстановите резервную копию.');
    }
};
