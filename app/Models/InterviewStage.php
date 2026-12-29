<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterviewStage extends Model
{
    use HasFactory;

    protected $primaryKey = 'interview_stage_id';

    protected $guarded = [];

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class, 'interview_stage_id', 'interview_stage_id');
    }
}
