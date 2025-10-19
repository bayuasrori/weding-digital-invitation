<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeddingParent extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'wedding_partner_id',
        'relation',
        'full_name',
        'nickname',
        'honorific',
        'is_deceased',
        'contact_phone',
        'contact_email',
        'address_line',
        'notes',
    ];

    /**
     * The partner (pengantin) this parent is linked to.
     */
    public function partner(): BelongsTo
    {
        return $this->belongsTo(WeddingPartner::class, 'wedding_partner_id');
    }
}
