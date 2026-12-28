<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('participants')) {
            return;
        }

        Schema::table('participants', function (Blueprint $table) {
            if (!Schema::hasColumn('participants', 'photo_left_path')) {
                $table->string('photo_left_path')->nullable()->after('photo_path');
            }
            if (!Schema::hasColumn('participants', 'photo_right_path')) {
                $table->string('photo_right_path')->nullable()->after('photo_left_path');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('participants')) {
            return;
        }

        Schema::table('participants', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('participants', 'photo_right_path') ? 'photo_right_path' : null,
                Schema::hasColumn('participants', 'photo_left_path') ? 'photo_left_path' : null,
            ]);

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
