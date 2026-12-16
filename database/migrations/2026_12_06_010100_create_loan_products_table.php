<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('loan_products')) {
            return;
        }

        Schema::create('loan_products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name', 120);
            $table->string('segment', 16);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        throw new LogicException('Миграция может использовать существующие данные. Для отката восстановите резервную копию.');
    }
};
