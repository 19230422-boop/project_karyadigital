<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmartResponse extends Model
{
    protected $fillable = ['respondent_name', 'ratings', 'utilities', 'scores'];

    protected $casts = [
        'ratings' => 'array',
        'utilities' => 'array',
        'scores' => 'array',
    ];

    public function smartImport(): BelongsTo
    {
        return $this->belongsTo(SmartImport::class);
    }
}
