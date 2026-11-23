<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumniProfile extends Model
{
    protected $table = 'alumni_profiles';

    protected $fillable = [
        'user_id',
        'organization_id',
        'full_name',
        'graduation_year',
        'profession',
        'current_organization',
        'biography',
        'photo_media_id',
        'visibility',
        'consent_to_publish_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'consent_to_publish_at' => 'datetime',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(
            MediaAsset::class,
            'photo_media_id'
        );
    }

    public function scopePubliclyVisible($query)
    {
        return $query
            ->where('status', 'active')
            ->where('visibility', 'public')
            ->whereNotNull('consent_to_publish_at');
    }
}
