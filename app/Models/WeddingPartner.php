<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WeddingPartner extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'wedding_id',
        'role',
        'full_name',
        'nickname',
        'honorific',
        'gender',
        'profession',
        'instagram_username',
        'facebook_url',
        'twitter_username',
        'bio',
        'photo_path',
        'display_order',
    ];

    /**
     * Wedding this partner belongs to.
     */
    public function wedding(): BelongsTo
    {
        return $this->belongsTo(Wedding::class);
    }

    /**
     * Parents or guardians of the partner.
     */
    public function parents(): HasMany
    {
        return $this->hasMany(WeddingParent::class);
    }
}
