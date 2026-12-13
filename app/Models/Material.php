<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    public const CATEGORIES = [
        'belajar' => 'Belajar',
        'kartu' => 'Kartu',
        'tutorial' => 'Tutorial',
    ];

    protected $fillable = [
        'category',
        'title',
        'content',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected $appends = [
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Kembalikan URL gambar penuh agar langsung bisa dimuat Unity lewat UnityWebRequestTexture.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image_path)) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return url(ltrim($this->image_path, '/'));
    }
}
