<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('deposits', 'segment')) {
            return;
        }

        Schema::table('deposits', function (Blueprint $table) {
            $table->string('segment', 16)->default('PERSONAL');
        });
    }

    public function down(): void
    {
        throw new LogicException('Миграция может использовать существующие данные. Для отката восстановите резервную копию.');
    }
};
