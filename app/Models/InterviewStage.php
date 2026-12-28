<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewStage extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function interview(): BelongsTo
    {
        return $this->belongsTo(Interview::class, 'interview_id', 'interview_id');
    }
}
