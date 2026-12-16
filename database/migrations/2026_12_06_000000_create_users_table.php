<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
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
    }

    public function down(): void
    {
        throw new LogicException('Миграция может использовать существующие данные. Для отката восстановите резервную копию.');
    }
};
