<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'label',
        'address_line1',
        'address_line2',
        'district',
        'city',
        'province',
        'postal_code',
        'country_code',
        'latitude',
        'longitude',
        'google_maps_url',
        'plus_code',
        'contact_phone',
        'contact_email',
        'notes',
    ];

    /**
     * Wedding events hosted at this venue.
     */
    public function events(): HasMany
    {
        return $this->hasMany(WeddingEvent::class);
    }
}
