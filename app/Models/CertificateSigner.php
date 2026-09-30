<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CertificateSigner extends Model
{
    protected $fillable = [
        'title',
        'name',
        'nip',
        'signature_path',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Resolve the appropriate signer based on a given test date.
     *
     * @param \DateTimeInterface|string|null $date
     * @return static|null
     */
    public static function getSignerForDate($date = null)
    {
        if (!$date) {
            $formattedDate = now()->format('Y-m-d');
        } elseif ($date instanceof \DateTimeInterface) {
            $formattedDate = $date->format('Y-m-d');
        } else {
            try {
                $formattedDate = Carbon::parse($date)->format('Y-m-d');
            } catch (\Exception $e) {
                $formattedDate = now()->format('Y-m-d');
            }
        }

        // 1. Primary lookup: test date falls between start_date and end_date
        $signer = static::where('is_active', true)
            ->where('start_date', '<=', $formattedDate)
            ->where(function ($query) use ($formattedDate) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', $formattedDate);
            })
            ->orderBy('start_date', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        if ($signer) {
            return $signer;
        }

        // 2. Fallback: if test date is earlier than all signers, use earliest
        $earliest = static::where('is_active', true)
            ->orderBy('start_date', 'asc')
            ->first();

        if ($earliest && $earliest->start_date->format('Y-m-d') > $formattedDate) {
            return $earliest;
        }

        // 3. Fallback: most recent active signer
        return static::where('is_active', true)
            ->orderBy('start_date', 'desc')
            ->first();
    }

    /**
     * Get the absolute filesystem path to this signer's signature image.
     *
     * @return string|null
     */
    public function getSignaturePath(): ?string
    {
        if ($this->signature_path && Storage::disk('public')->exists($this->signature_path)) {
            return storage_path('app/public/' . $this->signature_path);
        }

        if (file_exists(public_path('signature.png'))) {
            return public_path('signature.png');
        }

        return null;
    }

    /**
     * Get the web URL to this signer's signature image.
     *
     * @return string|null
     */
    public function getSignatureUrl(): ?string
    {
        if ($this->signature_path && Storage::disk('public')->exists($this->signature_path)) {
            return asset('storage/' . $this->signature_path);
        }

        if (file_exists(public_path('signature.png'))) {
            return asset('signature.png');
        }

        return null;
    }

    /**
     * Check if this signer uses a custom uploaded signature.
     *
     * @return bool
     */
    public function isCustomSignature(): bool
    {
        return !empty($this->signature_path) && Storage::disk('public')->exists($this->signature_path);
    }

    /**
     * Check if this signer is active for today's date.
     *
     * @return bool
     */
    public function getIsCurrentlyActiveAttribute(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $today = now()->format('Y-m-d');
        $start = $this->start_date ? $this->start_date->format('Y-m-d') : null;
        $end = $this->end_date ? $this->end_date->format('Y-m-d') : null;

        if ($start && $start > $today) {
            return false; // Future tenure
        }

        if ($end && $end < $today) {
            return false; // Past tenure
        }

        return true;
    }

    /**
     * Human-readable tenure period formatted in Indonesian.
     *
     * @return string
     */
    public function getPeriodLabelAttribute(): string
    {
        $startStr = $this->start_date ? $this->start_date->translatedFormat('d M Y') : '-';
        if ($this->end_date) {
            $endStr = $this->end_date->translatedFormat('d M Y');
            return "{$startStr} s.d. {$endStr}";
        }

        return "{$startStr} s.d. Sekarang";
    }

    /**
     * Status badge metadata.
     *
     * @return array
     */
    public function getStatusBadgeAttribute(): array
    {
        $today = now()->format('Y-m-d');
        $start = $this->start_date ? $this->start_date->format('Y-m-d') : null;
        $end = $this->end_date ? $this->end_date->format('Y-m-d') : null;

        if (!$this->is_active) {
            return ['label' => 'Nonaktif', 'class' => 'bg-danger'];
        }

        if ($start && $start > $today) {
            return ['label' => 'Akan Datang', 'class' => 'bg-info text-dark'];
        }

        if ($end && $end < $today) {
            return ['label' => 'Selesai (Masa Lalu)', 'class' => 'bg-secondary'];
        }

        return ['label' => 'Aktif Sekarang', 'class' => 'bg-success'];
    }
}
