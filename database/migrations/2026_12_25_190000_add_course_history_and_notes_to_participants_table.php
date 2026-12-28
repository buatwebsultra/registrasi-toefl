<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            if (!Schema::hasColumn('participants', 'has_taken_course')) {
                $table->boolean('has_taken_course')->default(false)->after('test_purpose');
            }
            if (!Schema::hasColumn('participants', 'course_notes')) {
                $table->text('course_notes')->nullable()->after('has_taken_course');
            }
            if (!Schema::hasColumn('participants', 'course_verification_status')) {
                $table->string('course_verification_status', 20)->nullable()->after('course_notes');
            }
            if (!Schema::hasColumn('participants', 'course_verified_by')) {
                $table->unsignedBigInteger('course_verified_by')->nullable()->after('course_verification_status');
            }
            if (!Schema::hasColumn('participants', 'course_verified_at')) {
                $table->timestamp('course_verified_at')->nullable()->after('course_verified_by');
            }
            if (!Schema::hasColumn('participants', 'course_admin_notes')) {
                $table->text('course_admin_notes')->nullable()->after('course_verified_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('participants', 'course_admin_notes') ? 'course_admin_notes' : null,
                Schema::hasColumn('participants', 'course_verified_at') ? 'course_verified_at' : null,
                Schema::hasColumn('participants', 'course_verified_by') ? 'course_verified_by' : null,
                Schema::hasColumn('participants', 'course_verification_status') ? 'course_verification_status' : null,
                Schema::hasColumn('participants', 'course_notes') ? 'course_notes' : null,
                Schema::hasColumn('participants', 'has_taken_course') ? 'has_taken_course' : null,
            ]);

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
