<?php

namespace App\Http\Controllers\Auth;

class LinkedInController extends SocialController
{
    protected string $driver = 'linkedin-openid';
    protected string $column = 'linkedin_id';
}
