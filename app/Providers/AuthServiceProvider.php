<?php

namespace App\Providers;

use App\Models\Annonce;
use App\Policies\AnnoncePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Annonce::class => AnnoncePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Autorisation temporaire : tous les utilisateurs connectés peuvent tout faire
        Gate::before(function ($user, $ability) {
            if ($user) {
                return true;
            }
        });
    }
}
