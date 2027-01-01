<?php

namespace App\Http\Controllers\Auth;

class GoogleController extends SocialController
{
    protected string $driver = 'google';
    protected string $column = 'google_id';
}
