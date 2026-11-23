<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediaAsset extends Model
{
    protected $table = 'media_assets';

    protected $fillable = [
        'organization_id',
        'uploaded_by',
        'disk',
        'path',
        'original_name',
        'mime_type',
        'size_bytes',
        'alt_text',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'featured_image_id');
    }
    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class, 'media_asset_id');
    }
}
