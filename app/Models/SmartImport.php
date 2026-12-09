<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SmartImport extends Model
{
    protected $fillable = ['filename', 'respondent_count'];

    public function responses(): HasMany
    {
        return $this->hasMany(SmartResponse::class);
    }
}
