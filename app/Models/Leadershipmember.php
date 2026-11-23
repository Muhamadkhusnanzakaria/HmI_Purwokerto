<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadershipMember extends Model
{
    protected $table = 'leadership_members';

    protected $fillable = [
        'leadership_period_id',
        'leadership_department_id',
        'name',
        'position',
        'student_id',
        'biography',
        'photo_media_id',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * Periode kepengurusan anggota.
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(
            LeadershipPeriod::class,
            'leadership_period_id'
        );
    }

    /**
     * Departemen tempat anggota bertugas.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(
            LeadershipDepartment::class,
            'leadership_department_id'
        );
    }

    /**
     * Foto anggota.
     */
    public function photo(): BelongsTo
    {
        return $this->belongsTo(
            MediaAsset::class,
            'photo_media_id'
        );
    }
}
