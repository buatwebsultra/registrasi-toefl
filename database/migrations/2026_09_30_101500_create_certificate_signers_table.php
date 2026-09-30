<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('certificate_signers', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('Head of UPA Bahasa UHO,');
            $table->string('name');
            $table->string('nip');
            $table->string('signature_path')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed initial signer from existing settings or defaults
        $title = Setting::get('certificate_signer_title', 'Head of UPA Bahasa UHO,');
        $name = Setting::get('certificate_signer_name', 'Ir. Uniadi Mangidi, S.T., M.T., M.Eng.Sc');
        $nip = Setting::get('certificate_signer_nip', '19750614 200212 1 002');
        $signaturePath = Setting::get('certificate_signature_path', null);

        DB::table('certificate_signers')->insert([
            'title' => $title,
            'name' => $name,
            'nip' => $nip,
            'signature_path' => $signaturePath,
            'start_date' => '2020-01-01',
            'end_date' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_signers');
    }
};
