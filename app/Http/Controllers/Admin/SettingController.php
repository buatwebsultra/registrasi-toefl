<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CertificateSigner;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check() && !auth()->user()->isAdmin()) {
                abort(403, 'Akses terbatas untuk Administrator.');
            }
            return $next($request);
        });
    }

    /**
     * Show the certificate settings page with all signers and active signer.
     */
    public function certificateSettings()
    {
        $signers = CertificateSigner::orderBy('start_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $signersJson = $signers->map(function ($s) {
            return [
                'id' => $s->id,
                'title' => $s->title,
                'name' => $s->name,
                'nip' => $s->nip,
                'start_date' => $s->start_date ? $s->start_date->format('Y-m-d') : null,
                'end_date' => $s->end_date ? $s->end_date->format('Y-m-d') : null,
                'signature_url' => $s->getSignatureUrl(),
                'period_label' => $s->period_label,
                'is_custom' => $s->isCustomSignature(),
            ];
        });

        $activeSigner = CertificateSigner::getSignerForDate(now());

        // Fallbacks for legacy view variables
        $signerTitle = $activeSigner ? $activeSigner->title : Setting::get('certificate_signer_title', 'Head of UPA Bahasa UHO,');
        $signerName = $activeSigner ? $activeSigner->name : Setting::get('certificate_signer_name', 'Ir. Uniadi Mangidi, S.T., M.T., M.Eng.Sc');
        $signerNip = $activeSigner ? $activeSigner->nip : Setting::get('certificate_signer_nip', '19750614 200212 1 002');
        $signatureUrl = $activeSigner ? $activeSigner->getSignatureUrl() : Setting::getSignatureUrl();
        $isCustomSignature = $activeSigner ? $activeSigner->isCustomSignature() : Setting::isCustomSignature();

        return view('admin.settings.certificate', compact(
            'signers',
            'signersJson',
            'activeSigner',
            'signerTitle',
            'signerName',
            'signerNip',
            'signatureUrl',
            'isCustomSignature'
        ));
    }

    /**
     * Store a new certificate signer with tenure period and signature image.
     */
    public function storeSigner(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'nip' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'signature_image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'auto_close_previous' => 'nullable|boolean',
        ], [
            'title.required' => 'Jabatan penandatangan wajib diisi.',
            'name.required' => 'Nama lengkap dan gelar wajib diisi.',
            'nip.required' => 'NIP pejabat penandatangan wajib diisi.',
            'start_date.required' => 'Tanggal mulai masa jabatan wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal akhir masa jabatan tidak boleh sebelum tanggal mulai.',
            'signature_image.image' => 'File tanda tangan harus berupa gambar.',
            'signature_image.mimes' => 'Format gambar harus PNG, JPG, atau JPEG (Direkomendasikan PNG transparan).',
            'signature_image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $startDate = Carbon::parse($request->start_date)->format('Y-m-d');
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->format('Y-m-d') : null;

        // Auto-close overlapping previous signers if checked or by default
        if ($request->boolean('auto_close_previous', true)) {
            $prevCloseDate = Carbon::parse($startDate)->subDay()->format('Y-m-d');
            CertificateSigner::where('start_date', '<', $startDate)
                ->where(function ($q) use ($startDate) {
                    $q->whereNull('end_date')
                      ->orWhere('end_date', '>=', $startDate);
                })
                ->update(['end_date' => $prevCloseDate]);
        }

        $signaturePath = null;
        if ($request->hasFile('signature_image')) {
            $signaturePath = $request->file('signature_image')->store('signatures', 'public');
        }

        $signer = CertificateSigner::create([
            'title' => trim($request->title),
            'name' => trim($request->name),
            'nip' => trim($request->nip),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'signature_path' => $signaturePath,
            'is_active' => true,
        ]);

        // Sync legacy settings if this signer is active today
        if ($signer->is_currently_active) {
            $this->syncGlobalSettings($signer);
        }

        ActivityLogger::log('Tambah Pejabat Sertifikat', 'Admin menambahkan pejabat penandatangan: ' . $signer->name . ' (Mulai ' . $signer->start_date->format('d/m/Y') . ')');

        return redirect()->route('admin.settings.certificate')->with('success', 'Pejabat penandatangan baru berhasil ditambahkan.');
    }

    /**
     * Update an existing certificate signer.
     */
    public function updateSigner(Request $request, $id)
    {
        $signer = CertificateSigner::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'nip' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'signature_image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'title.required' => 'Jabatan penandatangan wajib diisi.',
            'name.required' => 'Nama lengkap dan gelar wajib diisi.',
            'nip.required' => 'NIP pejabat penandatangan wajib diisi.',
            'start_date.required' => 'Tanggal mulai masa jabatan wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal akhir masa jabatan tidak boleh sebelum tanggal mulai.',
            'signature_image.image' => 'File tanda tangan harus berupa gambar.',
            'signature_image.mimes' => 'Format gambar harus PNG, JPG, atau JPEG (Direkomendasikan PNG transparan).',
            'signature_image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $signer->title = trim($request->title);
        $signer->name = trim($request->name);
        $signer->nip = trim($request->nip);
        $signer->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
        $signer->end_date = $request->filled('end_date') ? Carbon::parse($request->end_date)->format('Y-m-d') : null;

        if ($request->hasFile('signature_image')) {
            if ($signer->signature_path && Storage::disk('public')->exists($signer->signature_path)) {
                Storage::disk('public')->delete($signer->signature_path);
            }
            $signer->signature_path = $request->file('signature_image')->store('signatures', 'public');
        }

        $signer->save();

        // Sync legacy settings if this signer is active today
        if ($signer->is_currently_active) {
            $this->syncGlobalSettings($signer);
        }

        ActivityLogger::log('Update Pejabat Sertifikat', 'Admin memperbarui data pejabat penandatangan: ' . $signer->name);

        return redirect()->route('admin.settings.certificate')->with('success', 'Data pejabat penandatangan berhasil diperbarui.');
    }

    /**
     * Delete a signer.
     */
    public function deleteSigner($id)
    {
        if (CertificateSigner::count() <= 1) {
            return redirect()->route('admin.settings.certificate')->with('error', 'Tidak dapat menghapus pejabat satu-satunya dalam sistem.');
        }

        $signer = CertificateSigner::findOrFail($id);

        if ($signer->signature_path && Storage::disk('public')->exists($signer->signature_path)) {
            Storage::disk('public')->delete($signer->signature_path);
        }

        $name = $signer->name;
        $signer->delete();

        // Resync global setting to the current active signer
        $currentSigner = CertificateSigner::getSignerForDate(now());
        if ($currentSigner) {
            $this->syncGlobalSettings($currentSigner);
        }

        ActivityLogger::log('Hapus Pejabat Sertifikat', 'Admin menghapus pejabat penandatangan: ' . $name);

        return redirect()->route('admin.settings.certificate')->with('success', 'Data pejabat penandatangan berhasil dihapus.');
    }

    /**
     * Reset signature image of a signer back to system default.
     */
    public function resetSignerSignature($id)
    {
        $signer = CertificateSigner::findOrFail($id);

        if ($signer->signature_path && Storage::disk('public')->exists($signer->signature_path)) {
            Storage::disk('public')->delete($signer->signature_path);
        }

        $signer->signature_path = null;
        $signer->save();

        if ($signer->is_currently_active) {
            Setting::set('certificate_signature_path', null, 'certificate');
        }

        ActivityLogger::log('Reset Tanda Tangan Pejabat', 'Admin mengembalikan tanda tangan ' . $signer->name . ' ke default.');

        return redirect()->route('admin.settings.certificate')->with('success', 'Tanda tangan berhasil dikembalikan ke default sistem.');
    }

    /**
     * Legacy handler to update certificate settings (kept for backward compatibility).
     */
    public function updateCertificateSettings(Request $request)
    {
        $activeSigner = CertificateSigner::getSignerForDate(now());
        if ($activeSigner) {
            return $this->updateSigner($request, $activeSigner->id);
        }

        // If no signer exists, create one via storeSigner
        return $this->storeSigner($request);
    }

    /**
     * Legacy handler to delete signature image (kept for backward compatibility).
     */
    public function deleteCertificateSignature()
    {
        $activeSigner = CertificateSigner::getSignerForDate(now());
        if ($activeSigner) {
            return $this->resetSignerSignature($activeSigner->id);
        }

        return redirect()->route('admin.settings.certificate')->with('success', 'Gambar tanda tangan telah direset.');
    }

    /**
     * Helper to keep legacy Setting table in sync.
     */
    protected function syncGlobalSettings(CertificateSigner $signer): void
    {
        Setting::set('certificate_signer_title', $signer->title, 'certificate');
        Setting::set('certificate_signer_name', $signer->name, 'certificate');
        Setting::set('certificate_signer_nip', $signer->nip, 'certificate');
        Setting::set('certificate_signature_path', $signer->signature_path, 'certificate');
    }
}
