<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class TeacherAttendance extends Model
{
    protected $fillable = [
        'teacher_id',
        'date',
        'check_in_time',
        'check_in_photo',
        'check_in_lat',
        'check_in_lng',
        'check_in_address',
        'check_out_time',
        'check_out_photo',
        'check_out_lat',
        'check_out_lng',
        'check_out_address',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'check_in_lat' => 'float',
            'check_in_lng' => 'float',
            'check_out_lat' => 'float',
            'check_out_lng' => 'float',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function getCheckInPhotoUrlAttribute(): ?string
    {
        if (!$this->check_in_photo) {
            return null;
        }

        if (str_starts_with($this->check_in_photo, 'http')) {
            return $this->check_in_photo;
        }

        return Storage::disk('public')->url($this->check_in_photo);
    }

    public function getCheckOutPhotoUrlAttribute(): ?string
    {
        if (!$this->check_out_photo) {
            return null;
        }

        if (str_starts_with($this->check_out_photo, 'http')) {
            return $this->check_out_photo;
        }

        return Storage::disk('public')->url($this->check_out_photo);
    }

    public function getCheckInMapsUrlAttribute(): ?string
    {
        if (!$this->check_in_lat || !$this->check_in_lng) {
            return null;
        }

        return "https://www.google.com/maps?q={$this->check_in_lat},{$this->check_in_lng}";
    }

    public function getCheckOutMapsUrlAttribute(): ?string
    {
        if (!$this->check_out_lat || !$this->check_out_lng) {
            return null;
        }

        return "https://www.google.com/maps?q={$this->check_out_lat},{$this->check_out_lng}";
    }
}
