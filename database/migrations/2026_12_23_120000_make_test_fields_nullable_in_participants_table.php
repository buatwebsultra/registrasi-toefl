<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Allows participants to create an account first (status = 'registered')
     * before selecting a test schedule and uploading payment proof.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            Schema::table('participants', function (Blueprint $table) {
                $table->dropForeign(['schedule_id']);
            });
        }

        Schema::table('participants', function (Blueprint $table) {
            $table->unsignedBigInteger('schedule_id')->nullable()->change();
            $table->dateTime('payment_date')->nullable()->change();
            $table->string('test_category')->nullable()->change();
            $table->string('payment_proof_path')->nullable()->change();
        });

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            Schema::table('participants', function (Blueprint $table) {
                $table->foreign('schedule_id')
                    ->references('id')
                    ->on('schedules')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            Schema::table('participants', function (Blueprint $table) {
                $table->dropForeign(['schedule_id']);
            });
        }

        Schema::table('participants', function (Blueprint $table) {
            $table->unsignedBigInteger('schedule_id')->nullable(false)->change();
            $table->dateTime('payment_date')->nullable(false)->change();
            $table->string('test_category')->nullable(false)->change();
            $table->string('payment_proof_path')->nullable(false)->change();
        });

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            Schema::table('participants', function (Blueprint $table) {
                $table->foreign('schedule_id')
                    ->references('id')
                    ->on('schedules')
                    ->onDelete('cascade');
            });
        }
    }
};
