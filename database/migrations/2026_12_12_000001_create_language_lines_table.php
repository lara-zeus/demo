<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $table = (string) config('zeus-ui-text-manager.tables.language_lines', 'language_lines');

        if (! Schema::hasTable($table)) {
            Schema::create($table, function (Blueprint $table) {
                $table->id();
                $table->string('group', 255)->index();
                $table->string('key', 255);
                $table->json('text');
                $table->timestamp('panel_owned_at')->nullable();
                $table->timestamps();

                $table->unique(['group', 'key']);
            });

            return;
        }

        // The table already exists (spatie/laravel-translation-loader or a former manager):
        // add the marker and the unique pair, and abort, naming duplicates, instead of rewriting data.
        if (! Schema::hasColumn($table, 'panel_owned_at')) {
            Schema::table($table, function (Blueprint $table) {
                $table->timestamp('panel_owned_at')->nullable();
            });
        }

        if (! Schema::hasIndex($table, ['group', 'key'], 'unique')) {
            $duplicates = DB::table($table)
                ->select('group', 'key')
                ->groupBy('group', 'key')
                ->havingRaw('count(*) > 1')
                ->get();

            if ($duplicates->isNotEmpty()) {
                throw new RuntimeException(
                    'Cannot add the unique (group, key) index to [' . $table . '], duplicate texts exist: '
                    . $duplicates->map(fn ($row) => $row->group . ' / ' . $row->key)->implode(', ')
                );
            }

            Schema::table($table, function (Blueprint $table) {
                $table->unique(['group', 'key']);
            });
        }
    }

    public function down(): void
    {
        // The texts table is shared with the translation loader: it is never dropped here.
        $table = (string) config('zeus-ui-text-manager.tables.language_lines', 'language_lines');

        if (Schema::hasTable($table) && Schema::hasColumn($table, 'panel_owned_at')) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('panel_owned_at');
            });
        }
    }
};
