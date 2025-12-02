<?php
use Illuminate\Support\Facades\Gate;

public function boot(): void
{
    // Autorisation générale pour tout le panneau admin
    Gate::define('access-admin', function ($user) {
        return (bool) ($user->is_admin ?? false);
    });

    // Optionnel : permissions spécifiques
    Gate::define('manage-testimonials', function ($user) {
        return (bool) ($user->is_admin ?? false);
    });
}
