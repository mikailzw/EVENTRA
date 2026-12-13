<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    use HasFactory;

    public const STATUS_AKAN_DATANG = 'Akan Datang';
    public const STATUS_BERLANGSUNG = 'Berlangsung';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    /**
     * @var list<string>
     */
    public const STATUSES = [
        self::STATUS_AKAN_DATANG,
        self::STATUS_BERLANGSUNG,
        self::STATUS_SELESAI,
        self::STATUS_DIBATALKAN,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'code',
        'name',
        'description',
        'activity_date',
        'start_time',
        'end_time',
        'location',
        'person_in_charge',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
        ];
    }

    /**
     * Get the category that owns this activity.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Format start time to HH:MM.
     */
    public function getFormattedStartTimeAttribute(): string
    {
        return substr((string) $this->start_time, 0, 5);
    }

    /**
     * Format end time to HH:MM.
     */
    public function getFormattedEndTimeAttribute(): string
    {
        return substr((string) $this->end_time, 0, 5);
    }
}
