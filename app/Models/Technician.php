<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Technician extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'division',
        'branch_id',
        'phone',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class, 'branch_id');
    }
}
