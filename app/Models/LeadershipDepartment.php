<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadershipDepartment extends Model
{
    protected $table = 'leadership_departments';

    protected $fillable = [
        'leadership_period_id',
        'name',
        'slug',
        'description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * Periode kepengurusan departemen.
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(
            LeadershipPeriod::class,
            'leadership_period_id'
        );
    }

    /**
     * Anggota yang tergabung dalam departemen.
     */
    public function members(): HasMany
    {
        return $this->hasMany(
            LeadershipMember::class,
            'leadership_department_id'
        );
    }
}
