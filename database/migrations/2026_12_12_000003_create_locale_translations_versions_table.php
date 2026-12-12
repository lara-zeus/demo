<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $table = (string) config('zeus-ui-text-manager.tables.locale_translations_versions', 'zeus_locale_translations_versions');

        if (Schema::hasTable($table)) {
            return;
        }

        Schema::create($table, function (Blueprint $table) {
            $table->id();
            $table->string('version')->unique();
            $table->unsignedInteger('major');
            $table->unsignedInteger('minor');
            $table->json('files')->nullable();
            // Nullable and unique: `1` for the one active version, NULL for every other.
            $table->boolean('is_active')->nullable()->unique();
            $table->timestamp('activated_at')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['major', 'minor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists((string) config('zeus-ui-text-manager.tables.locale_translations_versions', 'zeus_locale_translations_versions'));
    }
};
