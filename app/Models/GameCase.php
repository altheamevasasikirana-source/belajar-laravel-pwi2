<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameCase extends Model
{
    protected $fillable = [
        'case_code',
        'title',
        'description',
        'available_endings',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'available_endings' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function progress(): HasMany
    {
        return $this->hasMany(PlayerProgress::class);
    }
}
