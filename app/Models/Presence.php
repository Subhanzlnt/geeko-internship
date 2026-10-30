<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presence extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'presence_date',
        'time_in',
        'time_out',
        'picture_in',
        'picture_out',
        'latitude_in',
        'longitude_in',
        'latitude_out',
        'longitude_out',
        'status',
        'notes',
    ];

    protected $casts = [
        'presence_date' => 'date',
        'latitude_in' => 'float',
        'longitude_in' => 'float',
        'latitude_out' => 'float',
        'longitude_out' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'ontime' => 'Tepat Waktu',
            'late' => 'Terlambat',
            'very_late' => 'Sangat Terlambat',
            'permit' => 'Izin',
            'sick' => 'Sakit',
            'holiday' => 'Libur',
            default => 'Tidak Hadir',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'ontime' => 'badge bg-success',
            'late' => 'badge bg-warning text-dark',
            'very_late' => 'badge bg-danger',
            'permit' => 'badge bg-info',
            'sick' => 'badge bg-secondary',
            'holiday' => 'badge bg-dark',
            default => 'badge bg-light text-dark',
        };
    }
}
