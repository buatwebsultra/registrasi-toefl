<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'answer',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope only active FAQs ordered by sort_order then id.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc');
    }

    /**
     * Render answer safely as HTML with clickable URLs and line breaks (XSS-safe).
     */
    public function getFormattedAnswerAttribute(): string
    {
        $escaped = e($this->answer);
        $linked = preg_replace(
            '~(https?://[^\s<]+)~i',
            '<a href="$1" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none">$1</a>',
            $escaped
        );

        return nl2br($linked);
    }
}
