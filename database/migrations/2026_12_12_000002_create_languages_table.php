<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $table = (string) config('zeus-ui-text-manager.tables.languages', 'zeus_languages');

        // Only the configured table is created. A pre-existing `languages` table is never touched.
        if (Schema::hasTable($table)) {
            return;
        }

        Schema::create($table, function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('flag')->nullable();
            $table->string('direction')->default('ltr');
            $table->string('status')->default('DRAFT');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists((string) config('zeus-ui-text-manager.tables.languages', 'zeus_languages'));
    }
};
