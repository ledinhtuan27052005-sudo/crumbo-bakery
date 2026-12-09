<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                if (!Schema::hasColumn('reviews', 'admin_reply')) {
                    $table->text('admin_reply')->nullable()->after('comment');
                }
                if (!Schema::hasColumn('reviews', 'admin_replied_at')) {
                    $table->timestamp('admin_replied_at')->nullable()->after('admin_reply');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                $cols = [];
                if (Schema::hasColumn('reviews', 'admin_reply')) {
                    $cols[] = 'admin_reply';
                }
                if (Schema::hasColumn('reviews', 'admin_replied_at')) {
                    $cols[] = 'admin_replied_at';
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
