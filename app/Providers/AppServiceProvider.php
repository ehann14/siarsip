<?php
namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        config(['app.timezone' => 'Asia/Jakarta']);
        date_default_timezone_set('Asia/Jakarta');

        Gate::define('manage', fn (User $user) => $user->isAdmin());
        Gate::define('manage-users', fn (User $user) => $user->isSuperAdmin());
        Gate::define('manage-types', fn (User $user) => $user->isSuperAdmin()
            || ($user->isAdmin() && DB::table('system_settings')->where('key', 'admin_manage_types')->value('value') !== '0'));
    }
}