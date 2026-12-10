<?php

namespace App\Policies;

use App\Models\CareerSeeker;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Auth\User as AuthUser;

class CareerSeekerPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewProfile(User $user, CareerSeeker $seeker)
    {
        return $this->hasAccess($user, $seeker);
    }

    public function viewCv(User $user, CareerSeeker $seeker): bool
    {
        return $this->hasAccess($user, $seeker);
    }

    public function hasAccess(User $user, CareerSeeker $seeker): bool
    {
        if ($this->isOwner($user, $seeker)) {
            return true;
        }
        $companyId = $user->company?->company_id;
        if (!$companyId) {
            return false;
        }
        return $seeker->applications()->whereHas('career', fn($q) => $q->where('company_id', $companyId))->exists();
    }

    //Upload Cv / Replace: for Cv Owner only
    public function manageCv(User $user, CareerSeeker $seeker): bool
    {
        return $this->isOwner($user, $seeker);
    }

    //Check if logged as the cv owner
    private function isOwner(User $user, CareerSeeker $seeker): bool
    {
        return $user->seeker?->is($seeker) ?? false;
    }
}
