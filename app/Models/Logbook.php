<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Logbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'log_date',
        'work_type',
        'job_category',
        'job_detail',
        'job_point',
        'repair_code',
        'customer_name',
        'cs_name',
        'technician_name',
        'description',
        'damage_description',
        'photo',
        'signature_intern',
        'signature_mentor',
        'mentor_feedback',
    ];

    protected $casts = [
        'log_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
