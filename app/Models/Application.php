<?php

namespace App\Models;

use Database\Factories\ApplicationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Application extends Model
{
    /** @use HasFactory<ApplicationFactory> */
    use HasFactory;

    protected $guarded = [];

    public function scopeRecievedApplications(Builder $query): Builder
    {
        $company_id = Auth::user()->company->company_id;

        return $query->where('company_id', $company_id);
    }

    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class, 'career_id', 'career_id');
    }

    public function seeker(): BelongsTo
    {
        return $this->belongsTo(CareerSeeker::class, 'seeker_id', 'seeker_id');
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class, 'application_id', 'id');
    }

    public function scopeApplied(Builder $query): Builder
    {
        return $query->where('status', 'applied');
    }

    public function scopeShortlisted(Builder $query): Builder
    {
        return $query->where('status', 'shortlisted');
    }

    public function scopeInterviews(Builder $query): Builder
    {
        return $query->where('status', 'interview');
    }

    public function scopeOffers(Builder $query): Builder
    {
        return $query->where('status', 'offered');
    }
}
