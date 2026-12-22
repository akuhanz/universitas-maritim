<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class MaritimeCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'requirements',
        'duration_days',
        'quota',
        'image',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'quota' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (MaritimeCourse $course): void {
            if (blank($course->slug) && filled($course->title)) {
                $course->slug = static::generateUniqueSlug($course->title, $course->id);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function shipSchedules(): HasMany
    {
        return $this->hasMany(ShipSchedule::class);
    }
}
