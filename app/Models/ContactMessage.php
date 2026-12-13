<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;

class ContactMessage extends Model
{
    /** @use HasFactory<\Database\Factories\ContactMessageFactory> */
    use HasFactory;
    protected $primaryKey = 'message_id';
    protected $guarded = [];
    public function sender()
    {
        return $this->morphTo();
    }
    public function scopeFromSeekers(Builder $query): Builder
    {
        return $query->where('sender_type', 'career_seeker');
    }
    public function scopeFromCompanies(Builder $query): Builder
    {
        return $query->where('sender_type', 'company');
    }
    public function scopeFromGuests(Builder $query): Builder
    {
        return $query->whereNull('sender_type');
    }
}
