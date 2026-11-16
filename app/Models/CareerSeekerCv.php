<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Number;

class CareerSeekerCv extends Model
{
    protected $primaryKey = 'cv_id';
    protected $guarded = [];

    public function seeker(): BelongsTo
    {
        return $this->belongsTo(CareerSeeker::class, 'seeker_id', 'seeker_id');
    }

    public function getReadableSizeAttribute(): string
    {
        return Number::fileSize($this->file_size ?? 0, precision: 1);
    }

    public function getExtensionAttribute(): string
    {
        return strtolower(pathinfo($this->original_name, PATHINFO_EXTENSION));
    }
}
