<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $table = 'organizations';

    protected $fillable = [
        'name',
        'slug',
        'type',
        'status',
    ];

    public function mediaAssets(): HasMany
    {
        return $this->hasMany(MediaAsset::class, 'organization_id');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'organization_id');
    }

    public function leadershipPeriods(): HasMany
    {
        return $this->hasMany(
            LeadershipPeriod::class,
            'organization_id'
        );
    }
}
