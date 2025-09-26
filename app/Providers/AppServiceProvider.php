<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model; // Add this import
use Illuminate\Database\LazyLoadingViolationException; // Optional: for custom handling

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Prevent lazy loading in non-production environments
        Model::preventLazyLoading(!$this->app->isProduction());
        
        // Optional: Custom handling for lazy loading violations
        Model::handleLazyLoadingViolationUsing(function ($model, $relation) {
            $class = get_class($model);
            
            // Log the violation instead of throwing an exception
            \Log::warning("Lazy loading detected: {$class}->{$relation}");
            
            // Or throw a custom exception if you prefer
            // throw new LazyLoadingViolationException(
            //     "Attempted to lazy load [{$relation}] on model [{$class}]."
            // );
        });
    }
}