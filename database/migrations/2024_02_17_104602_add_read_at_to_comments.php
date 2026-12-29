<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('comments', 'read_at')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->dateTime('read_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('comments', 'read_at')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->dropColumn('read_at');
            });
        }
    }
};
