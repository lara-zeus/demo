<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('departments') && ! Schema::hasColumn('departments', 'tenant_id')) {
            Schema::table('departments', function (Blueprint $table): void {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('id')->index();
            });
        }

        if (Schema::hasTable('letters')) {
            Schema::table('letters', function (Blueprint $table): void {
                if (! Schema::hasColumn('letters', 'tenant_id')) {
                    $table->unsignedBigInteger('tenant_id')->nullable()->after('id')->index();
                }

                if (! Schema::hasColumn('letters', 'mail_type')) {
                    $table->string('mail_type')->nullable()->after('status')->index();
                }

                if (! Schema::hasColumn('letters', 'read_at')) {
                    $table->timestamp('read_at')->nullable()->after('reply_message');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('letters')) {
            Schema::table('letters', function (Blueprint $table): void {
                if (Schema::hasColumn('letters', 'tenant_id')) {
                    $table->dropIndex(['tenant_id']);
                    $table->dropColumn('tenant_id');
                }

                if (Schema::hasColumn('letters', 'mail_type')) {
                    $table->dropIndex(['mail_type']);
                    $table->dropColumn('mail_type');
                }

                if (Schema::hasColumn('letters', 'read_at')) {
                    $table->dropColumn('read_at');
                }
            });
        }

        if (Schema::hasTable('departments') && Schema::hasColumn('departments', 'tenant_id')) {
            Schema::table('departments', function (Blueprint $table): void {
                $table->dropIndex(['tenant_id']);
                $table->dropColumn('tenant_id');
            });
        }
    }
};
