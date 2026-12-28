<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'level',
        'nim_prefix',
        'passing_grade',
        'faculty_id',
    ];

    public function getNimPrefixListAttribute(): array
    {
        if (empty($this->nim_prefix)) {
            return [];
        }

        return array_values(array_filter(array_map(
            fn ($item) => strtoupper(trim($item)),
            explode(',', (string) $this->nim_prefix)
        )));
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }
}