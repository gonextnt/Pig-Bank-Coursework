<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('loan_status_events')) {
            return;
        }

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
        throw new LogicException('Миграция может использовать существующие данные. Для отката восстановите резервную копию.');
    }
};
