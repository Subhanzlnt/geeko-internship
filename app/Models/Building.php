<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Building extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'address',
        'phone',
        'latitude',
        'longitude',
        'radius_meters',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'radius_meters' => 'integer',
    ];

    public function internProfiles(): HasMany
    {
        return $this->hasMany(InternProfile::class);
    }

    public function customerServices(): HasMany
    {
        return $this->hasMany(CustomerService::class, 'branch_id');
    }

    public function technicians(): HasMany
    {
        return $this->hasMany(Technician::class, 'branch_id');
    }

    /**
     * Calculate distance in meters using Haversine formula
     */
    public function getDistanceTo(float $lat, float $lng): float
    {
        $earthRadius = 6371000; // meters

        $latFrom = deg2rad($this->latitude);
        $lonFrom = deg2rad($this->longitude);
        $latTo = deg2rad($lat);
        $lonTo = deg2rad($lng);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }

    /**
     * Check if given coordinates are within the allowed radius
     */
    public function isWithinRadius(float $lat, float $lng): bool
    {
        return $this->getDistanceTo($lat, $lng) <= $this->radius_meters;
    }
}
