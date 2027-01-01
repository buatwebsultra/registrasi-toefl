<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Participant extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_STUDENT = 'mahasiswa';
    public const TYPE_GENERAL = 'umum';

    /**
     * Ensure credentials (username, password, verification_token) are cleared
     * whenever a participant record is soft-deleted so the username can be reused
     * and credentials are no longer retained.
     */
    protected static function booted(): void
    {
        static::deleting(function (Participant $participant) {
            if (!$participant->isForceDeleting()) {
                $participant->forceFill([
                    'username' => null,
                    'password' => null,
                    'verification_token' => null,
                ])->saveQuietly();
            }
        });
    }

    /**
     * SECURITY: Use $guarded instead of $fillable to be more restrictive
     * Only guard these critical fields from mass assignment
     */
    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Fields that should ONLY be updated by admin
     */
    protected $adminOnlyFields = [
        'seat_number',
        'status',
        'seat_status',
        'test_score',
        'passed',
        'attendance',
        'attendance_marked_at',
        'rejection_message',
        'reading_score',
        'listening_score',
        'speaking_score',
        'writing_score',
        'test_format',
        'listening_score_pbt',
        'structure_score_pbt',
        'reading_score_pbt',
        'total_score_pbt',
        'is_score_validated',
        'score_validated_at',
        'raw_listening_pbt',
        'raw_structure_pbt',
        'raw_reading_pbt',
        'course_verification_status',
        'course_verified_by',
        'course_verified_at',
        'course_admin_notes',
    ];

    /**
     * Fields that should ONLY be updated by system
     */
    protected $systemOnlyFields = [
        'verification_token',
        'temp_seat_number',
    ];

    protected $attributes = [
        'seat_number' => null,  // Default value for seat_number
    ];

    protected $casts = [
        'birth_date' => 'date',
        'payment_date' => 'datetime',
        'test_date' => 'date',
        'test_score' => 'integer',
        'reading_score' => 'decimal:1',
        'listening_score' => 'decimal:1',
        'speaking_score' => 'decimal:1',
        'writing_score' => 'decimal:1',
        'listening_score_pbt' => 'integer',
        'structure_score_pbt' => 'integer',
        'reading_score_pbt' => 'integer',
        'total_score_pbt' => 'integer',
        'passed' => 'boolean',
        'test_format' => 'string',
        'attendance_marked_at' => 'datetime',
        'is_score_validated' => 'boolean',
        'score_validated_at' => 'datetime',
        'raw_listening_pbt' => 'integer',
        'raw_structure_pbt' => 'integer',
        'raw_reading_pbt' => 'integer',
        'has_taken_course' => 'boolean',
        'course_verified_at' => 'datetime',
    ];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function courseVerifier()
    {
        return $this->belongsTo(User::class, 'course_verified_by');
    }

    public function hasCourseInfo(): bool
    {
        return (bool) $this->has_taken_course || !empty(trim((string) $this->course_notes));
    }

    /**
     * Relationship to find other participations by the same NIM
     * Used for the "Riwayat Tes" feature
     */
    public function previousParticipations()
    {
        $relation = $this->hasMany(self::class, 'nim', 'nim')
            ->whereNotNull('schedule_id');

        if ($this->exists) {
            $relation->where('id', '!=', $this->id);
        }

        return $relation;
    }

    // Accessor to get academic level from study program
    public function getAcademicLevelAttribute()
    {
        if ($this->isGeneral()) {
            return 'general';
        }

        // Try to get from study program first
        if ($this->studyProgram && $this->studyProgram->level) {
            $levelMap = [
                'diploma' => 'diploma',
                'diploma 3' => 'diploma',
                'diploma 3 (d3)' => 'diploma',
                'd3' => 'diploma',
                'bachelor' => 'undergraduate',
                'sarjana' => 'undergraduate',
                's1' => 'undergraduate',
                'undergraduate' => 'undergraduate',
                'master' => 'master',
                'magister' => 'master',
                's2' => 'master',
                'graduate' => 'master',
                'doctor' => 'doctorate',
                'doktor' => 'doctorate',
                's3' => 'doctorate',
                'doctoral' => 'doctorate',
                'doctorate' => 'doctorate',
            ];

            $rawLevel = strtolower(trim((string) $this->studyProgram->level));

            // Check exact match first
            if (isset($levelMap[$rawLevel])) {
                return $levelMap[$rawLevel];
            }

            // Check if level contains keywords
            if (str_contains($rawLevel, 'd3') || str_contains($rawLevel, 'diploma')) {
                return 'diploma';
            }
            if (str_contains($rawLevel, 's1') || str_contains($rawLevel, 'sarjana') || str_contains($rawLevel, 'bachelor')) {
                return 'undergraduate';
            }
            if (str_contains($rawLevel, 's2') || str_contains($rawLevel, 'magister') || str_contains($rawLevel, 'master')) {
                return 'master';
            }
            if (str_contains($rawLevel, 's3') || str_contains($rawLevel, 'doktor') || str_contains($rawLevel, 'doctor')) {
                return 'doctorate';
            }

            return $rawLevel;
        }

        $attrLevel = $this->attributes['academic_level'] ?? 'undergraduate';
        return is_string($attrLevel) ? strtolower(trim($attrLevel)) : 'undergraduate';
    }

    public function getAcademicLevelDisplayAttribute()
    {
        $academicLevel = $this->academic_level;
        $levelDisplay = [
            'diploma' => 'DIPLOMA 3 (D3)',
            'undergraduate' => 'SARJANA S1',
            'master' => 'MAGISTER S2',
            'doctorate' => 'DOKTOR S3',
            'general' => 'PESERTA UMUM',
        ];

        return $levelDisplay[$academicLevel] ?? strtoupper((string) $academicLevel);
    }

    public function getAcademicLevelFullAttribute()
    {
        $academicLevel = $this->academic_level;
        $levelFull = [
            'diploma' => 'Diploma 3 (D3)',
            'undergraduate' => 'Sarjana S1',
            'master' => 'Magister S2',
            'doctorate' => 'Doktor S3',
            'general' => 'Peserta Umum',
        ];

        return $levelFull[$academicLevel] ?? $academicLevel;
    }

    public function getExamTypeAttribute()
    {
        $academicLevel = $this->academic_level;
        $examType = [
            'diploma' => 'tugas akhir',
            'undergraduate' => 'skripsi',
            'master' => 'tesis',
            'doctorate' => 'disertasi',
        ];

        return $examType[$academicLevel] ?? 'skripsi';
    }

    // Accessor to get the effective seat number based on status
    public function getEffectiveSeatNumberAttribute()
    {
        if ($this->seat_status === 'confirmed') {
            return $this->seat_number;
        } elseif ($this->seat_status === 'reserved') {
            return $this->temp_seat_number ?? 'Belum Ditentukan';
        }
        return $this->seat_number ?? 'Belum Ditentukan';
    }

    // Check if seat is confirmed
    public function isSeatConfirmed()
    {
        return $this->seat_status === 'confirmed';
    }

    // Check if participant has only created an account and not yet registered for a test
    public function isAccountOnly(): bool
    {
        return is_null($this->schedule_id) || $this->status === 'registered';
    }

    // Check if participant has registered for a test schedule
    public function hasTestRegistration(): bool
    {
        return !is_null($this->schedule_id) && $this->status !== 'registered';
    }

    public function isGeneral(): bool
    {
        return ($this->attributes['participant_type'] ?? self::TYPE_STUDENT) === self::TYPE_GENERAL;
    }

    public function isStudent(): bool
    {
        return !$this->isGeneral();
    }

    public function getParticipantTypeLabelAttribute(): string
    {
        return $this->isGeneral() ? 'Peserta Umum' : 'Mahasiswa';
    }

    public function getIdentityLabelAttribute(): string
    {
        return $this->isGeneral() ? 'NIK / No. Identitas' : 'NIM';
    }

    /**
     * Canonical test category display label:
     * - Peserta Umum -> TOEFL Equivalent
     * - S2/S3 (Magister/Doktor) -> TOEFL-EQUIVALENT
     * - S1/D3 -> TOEFL-LIKE
     */
    public function getDisplayTestCategoryAttribute(): string
    {
        if ($this->isGeneral()) {
            return 'TOEFL Equivalent';
        }

        $isGraduate = \Illuminate\Support\Str::contains(
            strtolower((string) $this->academic_level),
            ['s2', 's3', 'magister', 'doktor', 'master', 'doctor']
        );

        return $isGraduate ? 'TOEFL-EQUIVALENT' : 'TOEFL-LIKE';
    }

    // Check if seat is reserved (pending verification)
    public function isSeatReserved()
    {
        return $this->seat_status === 'reserved';
    }

    // Check if participant is present
    public function isPresent()
    {
        return $this->attendance === 'present';
    }

    // Check if participant is absent
    public function isAbsent()
    {
        return $this->attendance === 'absent';
    }

    // Check if participant has permission
    public function hasPermission()
    {
        return $this->attendance === 'permission';
    }

    /**
     * Helper method to normalize academic level to one of three standard values
     * Returns: 'undergraduate', 'master', or 'doctorate'
     */
    private function getNormalizedAcademicLevel()
    {
        // Try to get from study program first
        if ($this->studyProgram && $this->studyProgram->level) {
            $levelMap = [
                'bachelor' => 'undergraduate',
                'sarjana' => 'undergraduate',
                's1' => 'undergraduate',
                'undergraduate' => 'undergraduate',
                'master' => 'master',
                'magister' => 'master',
                's2' => 'master',
                'graduate' => 'master',
                'doctor' => 'doctorate',
                'doktor' => 'doctorate',
                's3' => 'doctorate',
                'doctoral' => 'doctorate',
                'doctorate' => 'doctorate',
            ];

            $rawLevel = strtolower(trim((string) $this->studyProgram->level));

            // Check exact match first
            if (isset($levelMap[$rawLevel])) {
                return $levelMap[$rawLevel];
            }

            // Check if level contains keywords
            if (strpos($rawLevel, 's1') !== false || strpos($rawLevel, 'sarjana') !== false || strpos($rawLevel, 'bachelor') !== false) {
                return 'undergraduate';
            }
            if (strpos($rawLevel, 's2') !== false || strpos($rawLevel, 'magister') !== false || strpos($rawLevel, 'master') !== false) {
                return 'master';
            }
            if (strpos($rawLevel, 's3') !== false || strpos($rawLevel, 'doktor') !== false || strpos($rawLevel, 'doctor') !== false) {
                return 'doctorate';
            }
        }

        // Fallback to attributes
        $attrLevel = $this->attributes['academic_level'] ?? null;
        if ($attrLevel) {
            $attrLevel = strtolower(trim((string) $attrLevel));

            // Check keywords in attribute
            if (
                strpos($attrLevel, 's1') !== false || strpos($attrLevel, 'sarjana') !== false ||
                strpos($attrLevel, 'bachelor') !== false || strpos($attrLevel, 'undergraduate') !== false
            ) {
                return 'undergraduate';
            }
            if (
                strpos($attrLevel, 's2') !== false || strpos($attrLevel, 'magister') !== false ||
                strpos($attrLevel, 'master') !== false
            ) {
                return 'master';
            }
            if (
                strpos($attrLevel, 's3') !== false || strpos($attrLevel, 'doktor') !== false ||
                strpos($attrLevel, 'doctor') !== false
            ) {
                return 'doctorate';
            }
        }

        // Default to undergraduate (safest default for majority of cases)
        return 'undergraduate';
    }

    // Accessor to get canonical passing grade threshold (matches getPassedAttribute)
    public function getEffectivePassingGradeAttribute(): int
    {
        if ($this->studyProgram && $this->studyProgram->passing_grade !== null) {
            return (int) $this->studyProgram->passing_grade;
        }

        return match ($this->getNormalizedAcademicLevel()) {
            'master' => 450,
            'doctorate' => 500,
            default => 410,
        };
    }

    // Accessor to dynamically calculate passed status based on academic level thresholds
    public function getPassedAttribute()
    {
        // If there's no test score, participant is not passed
        if (!$this->test_score) {
            return null;
        }

        return $this->test_score >= $this->effective_passing_grade;
    }

    /**
     * Get photo URL with fallback handling
     * Returns route to download photo or null if not available
     */
    public function getPhotoUrlAttribute()
    {
        if (!$this->photo_path) {
            return null;
        }

        // Check if photo exists in private storage disk
        if (\Storage::disk('private')->exists($this->photo_path)) {
            return route('participant.file.download', ['id' => $this->id, 'type' => 'photo']);
        }

        return null;
    }

    public function getPhotoLeftUrlAttribute()
    {
        if (!$this->photo_left_path) {
            return null;
        }

        if (\Storage::disk('private')->exists($this->photo_left_path)) {
            return route('participant.file.download', ['id' => $this->id, 'type' => 'photo_left']);
        }

        return null;
    }

    public function getPhotoRightUrlAttribute()
    {
        if (!$this->photo_right_path) {
            return null;
        }

        if (\Storage::disk('private')->exists($this->photo_right_path)) {
            return route('participant.file.download', ['id' => $this->id, 'type' => 'photo_right']);
        }

        return null;
    }

    public function hasSidePhotos(): bool
    {
        return !empty($this->photo_left_path) && !empty($this->photo_right_path);
    }


    /**
     * SECURITY: Safe update method for participant-initiated updates
     */
    public function safeParticipantUpdate(array $data)
    {
        $allowedFields = ['payment_date', 'payment_proof_path', 'test_category', 'schedule_id'];
        $safeData = array_intersect_key($data, array_flip($allowedFields));
        return $this->update($safeData);
    }

    /**
     * SECURITY: Safe update method for admin updates
     */
    /**
     * SECURITY: Safe update method for admin updates
     */
    public function safeAdminUpdate(array $data)
    {
        $filteredData = array_diff_key($data, array_flip($this->systemOnlyFields));
        return $this->update($filteredData);
    }

    /**
     * Get the most recent previous participant record with the same NIM
     */
    public function getPreviousParticipationAttribute()
    {
        return self::where('nim', $this->nim)
            ->where('id', '!=', $this->id)
            ->whereNotNull('payment_proof_path')
            ->orderBy('created_at', 'desc')
            ->first();
    }
}
