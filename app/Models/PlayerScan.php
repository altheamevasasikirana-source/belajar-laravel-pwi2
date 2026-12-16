<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerScan extends Model
{
    protected $fillable = [
        'user_id',
        'game_case_id',
        'first_scanned_at',
        'last_scanned_at',
        'scan_count',
    ];

    protected function casts(): array
    {
        return [
            'first_scanned_at' => 'datetime',
            'last_scanned_at' => 'datetime',
            'scan_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gameCase(): BelongsTo
    {
        return $this->belongsTo(GameCase::class);
    }
}
