<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Wedding extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'slug',
        'title',
        'tagline',
        'wedding_date',
        'welcome_message',
        'timezone',
        'primary_color',
        'secondary_color',
        'hero_image_path',
        'audio_track_path',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'wedding_date' => 'date',
    ];

    /**
     * Wedding owner (back office user).
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Wedding partners (bride/groom).
     */
    public function partners(): HasMany
    {
        return $this->hasMany(WeddingPartner::class)->orderBy('display_order');
    }

    /**
     * Events attached to this wedding (ceremony, reception, etc.).
     */
    public function events(): HasMany
    {
        return $this->hasMany(WeddingEvent::class)->orderBy('display_order');
    }

    /**
     * Relationship story timeline entries for this wedding.
     */
    public function stories(): HasMany
    {
        return $this->hasMany(WeddingStory::class)
            ->orderBy('happened_at')
            ->orderBy('display_order');
    }

    /**
     * Parents or guardians associated via wedding partners.
     */
    public function parents(): HasManyThrough
    {
        return $this->hasManyThrough(
            WeddingParent::class,
            WeddingPartner::class,
            firstKey: 'wedding_id',
            secondKey: 'wedding_partner_id'
        );
    }
}
