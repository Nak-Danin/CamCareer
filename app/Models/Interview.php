<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interview extends Model
{
    use HasFactory;

    protected $primaryKey = 'interview_id';

    protected $guarded = [];

    public function roundNumber(): int
    {
        if ($this->interview_stage_id !== null) {
            return (int) $this->interview_stage_id;
        }

        if (! $this->exists || ! $this->getKey()) {
            return 1;
        }

        return (int) static::query()
            ->where('application_id', $this->application_id)
            ->where('interview_id', '<=', $this->getKey())
            ->count();
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class, 'application_id', 'id');
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(InterviewStage::class, 'interview_stage_id', 'interview_stage_id');
    }
}
