<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Comment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\Post;
use App\Observers\PostObserver;
use App\Policies\CategoryPolicy;
use App\Policies\PostPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
       // Gate: admin has full access
        Gate::define('is-admin', function ($user) {
            return $user->role === 'admin';
        });

        // Gate: user can delete only his own comment
        Gate::define('delete-comment', function ($user, Comment $comment) {
            return $comment->user_id === $user->id;
        });

        Gate::define('approve-comment', function ($user) {
            return $user->role === 'admin';
        });

         Post::observe(PostObserver::class);
         Gate::policy(Category::class , CategoryPolicy::class);
         Gate::policy(Post::class , PostPolicy::class);
    }
}
