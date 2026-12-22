<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('mark_like') && ! Schema::hasTable('mark_likes')) {
            Schema::rename('mark_like', 'mark_likes');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('mark_likes') && ! Schema::hasTable('mark_like')) {
            Schema::rename('mark_likes', 'mark_like');
        }
    }
};
