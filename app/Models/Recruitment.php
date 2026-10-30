<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recruitment extends Model
{
    use HasFactory;

    protected $fillable = [
        'leader_name',
        'leader_email',
        'leader_phone',
        'leader_address',
        'school_name',
        'school_address',
        'mentor_name',
        'mentor_phone',
        'members',
        'duration_months',
        'cover_letter_file',
        'proposal_file',
        'status',
        'reply_letter_file',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            default => 'Menunggu Review',
        };
    }
}
