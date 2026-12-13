<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CareerSeeker extends Model
{
    /** @use HasFactory<\Database\Factories\CareerSeekerFactory> */
    use HasFactory;
    protected $primaryKey = 'seeker_id';
    protected $guarded = [];
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'seeker_id', 'seeker_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    public function cv(): HasOne
    {
        return $this->hasOne(CareerSeekerCv::class, 'seeker_id', 'seeker_id');
    }
    public function contactMessages()
    {
        return $this->morphMany(ContactMessage::class, 'sender');
    }
}
