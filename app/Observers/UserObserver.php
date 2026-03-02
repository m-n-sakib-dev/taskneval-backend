<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserObserver
{


    public function created(User $user): void
    {
        Log::info('user data created', $user);
    }

    public function updated(User $user): void
    {
        Log::info('user data updated', $user);
    }

    public function deleted(User $user): void
    {
        Log::info('user data deleted', $user);
    }
}
