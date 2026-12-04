<?php

namespace Larch\Core;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Larch\Core\Models\Entry;
use Larch\Core\Models\Group;
use Larch\Core\Policies\EntryPolicy;
use Larch\Core\Policies\GroupPolicy;

class CoreServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the core domain package.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        Factory::guessFactoryNamesUsing(
            fn (string $model): string => 'Larch\\Core\\Database\\Factories\\'.class_basename($model).'Factory',
        );

        Factory::guessModelNamesUsing(
            fn (Factory $factory): string => 'Larch\\Core\\Models\\'.Str::replaceLast('Factory', '', class_basename($factory)),
        );

        Gate::policy(Entry::class, EntryPolicy::class);
        Gate::policy(Group::class, GroupPolicy::class);
    }
}
