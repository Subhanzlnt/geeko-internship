<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'address',
        'phone',
        'email',
    ];

    public function internProfiles(): HasMany
    {
        return $this->hasMany(InternProfile::class);
    }

    public function mentors(): HasMany
    {
        return $this->hasMany(User::class, 'school_id')->where('role', 'mentor');
    }
}
