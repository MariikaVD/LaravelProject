<?php

namespace App\Providers;

use App\Models\Note;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('edit-note', function (User $user, Note $note) {
            return $note->user->is($user);
        });
    }
}
