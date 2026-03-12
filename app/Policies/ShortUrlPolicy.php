<?php

namespace App\Policies;

use App\Models\ShortUrl;
use App\Models\User;

class ShortUrlPolicy
{
    public function create(User $user): bool
    {
        // Only users with the 'generate_url' grant can create short urls
        return $user->hasGrant('generate_url');
    }

    public function viewAny(User $user): bool
    {
        // Everyone authenticated can view lists; controller will restrict results by role
        return true;
    }

    public function resolve(User $user, ShortUrl $shortUrl): bool
    {
        // Only authenticated users can resolve (route protected by auth)
        return true;
    }
}
