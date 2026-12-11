<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use SoftDeletes;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'teacher_id',
        'credits',
    ];

    /**
     * Tipe data casts untuk atribut model.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'credits' => 'integer',
        'teacher_id' => 'integer',
    ];

    /**
     * Relasi ke pengampu utama mata pelajaran (Tutor).
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Relasi ke seluruh materi pembelajaran dalam kurikulum mapel ini.
     */
    public function learningMaterials(): HasMany
    {
        return $this->hasMany(LearningMaterial::class);
    }

    /**
     * Relasi ke seluruh instrumen penugasan terstruktur.
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    /**
     * Relasi ke seluruh paket asesmen/ujian CBT.
     */
    public function examinations(): HasMany
    {
        return $this->hasMany(Examination::class);
    }

    /**
     * Scope pencarian berdasarkan nama atau kode mata pelajaran.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $subQuery) use ($term) {
            $subQuery->where('name', 'like', "%{$term}%")
                ->orWhere('code', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /**
     * Helper untuk mendapatkan bobot Jam Pembelajaran / SKS berformat.
     */
    public function getFormattedCreditsAttribute(): string
    {
        return "{$this->credits} JP";
    }
}
