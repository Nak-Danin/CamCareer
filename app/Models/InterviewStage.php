<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InterviewStage extends Model
{
    use HasFactory;

    protected $primaryKey = 'interview_stage_id';

    protected $guarded = [];

    public function interview(): HasOne
    {
        return $this->hasOne(Interview::class, 'interview_stage_id', 'interview_stage_id');
    }
}
