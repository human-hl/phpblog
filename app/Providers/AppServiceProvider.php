<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
    protected $policies = [
    \App\Models\Post::class => \App\Policies\PostPolicy::class,
    \App\Models\Category::class => \App\Policies\CategoryPolicy::class,
    \App\Models\Tag::class => \App\Policies\TagPolicy::class,
    \App\Models\User::class => \App\Policies\UserPolicy::class,
    \App\Models\Comment::class => \App\Policies\CommentPolicy::class,
];

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
