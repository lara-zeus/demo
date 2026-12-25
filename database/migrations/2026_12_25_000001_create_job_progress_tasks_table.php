<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $name = (string) config('zeus-job-progress.tables.tasks', 'zeus_job_tasks');

        // Short index names: with a long table name, the default ones pass the MySQL limit of 64
        // characters. The hash keeps them unique in a PostgreSQL schema that two apps share.
        $hash = substr(md5(Schema::getConnection()->getTablePrefix() . $name), 0, 8);
        $index = fn (string $columns): string => "zeus_job_tasks_{$hash}_{$columns}";

        Schema::create($name, function (Blueprint $table) use ($index) {
            $table->id();

            // The composite index below serves the owner morph, so `morphs()` is not used here.
            $table->string('owner_type');

            match (Builder::$defaultMorphKeyType) {
                'uuid' => $table->uuid('owner_id'),
                'ulid' => $table->ulid('owner_id'),
                default => $table->unsignedBigInteger('owner_id'),
            };

            $table->nullableMorphs('related', $index('related'));
            $table->string('panel_id')->nullable();
            $table->string('title');
            $table->string('job_class');
            $table->string('locale', 12)->nullable();
            $table->string('guard_key', 64)->nullable();
            $table->string('open_key', 64)->nullable()->unique($index('open_key'));
            $table->string('status');
            $table->unsignedTinyInteger('progress')->nullable();
            $table->string('step')->nullable();
            $table->unsignedSmallInteger('attempts')->default(1);
            $table->boolean('is_retryable')->default(false);
            $table->boolean('notifies')->default(true);
            $table->longText('payload')->nullable();
            $table->string('result_disk')->nullable();
            $table->string('result_path')->nullable();
            $table->string('result_name')->nullable();
            $table->text('result_url')->nullable();
            $table->nullableMorphs('result_record', $index('result_record'));
            $table->text('result_message')->nullable();
            $table->string('failure_reason')->nullable();
            $table->text('failure_message')->nullable();
            $table->text('failure_detail')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index(['owner_type', 'owner_id', 'id'], $index('owner'));
            $table->index(['status', 'updated_at'], $index('status_updated'));
            $table->index(['status', 'finished_at'], $index('status_finished'));
        });
    }

    public function down(): void
    {
        Schema::dropIfExists((string) config('zeus-job-progress.tables.tasks', 'zeus_job_tasks'));
    }
};
