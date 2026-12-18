<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sync_logs', function (Blueprint $table) {
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->unsignedInteger('total_fetched')->default(0);
            $table->unsignedInteger('total_inserted')->default(0);
            $table->unsignedInteger('total_updated')->default(0);
            $table->text('error_message')->nullable();
        });
    }

    public function down(): void
    {
        $columns = [
            'started_at',
            'finished_at',
            'total_fetched',
            'total_inserted',
            'total_updated',
            'error_message',
        ];

        foreach ($columns as $column) {
            if (Schema::hasColumn('sync_logs', $column)) {
                Schema::table('sync_logs', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};