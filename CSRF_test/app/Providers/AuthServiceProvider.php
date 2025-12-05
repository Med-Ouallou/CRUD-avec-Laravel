<?php

namespace App\Providers;

use App\Models\Article;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerPolicies();
        
        Gate::define('create-article', function ($user) {
            // Auteur = is_admin = false → peut créer
            // Admin  = is_admin = true  → ne peut pas créer
            return $user->is_admin === false;
        });

        Gate::define('delete-article', function ($user, Article $article) {
            // Admin → peut tout supprimer
            if ($user->is_admin) {
                return true;
            }

            // Auteur → peut supprimer seulement ses propres articles
            return $article->user_id === $user->id;
        });
    }
}