<?php
namespace App\Providers;

use App\Models\LetterType;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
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

        $log = fn (string $action, ?int $userId = null) => DB::table('archive_activity_logs')
            ->insert(['user_id' => $userId ?? auth()->id(), 'action' => $action, 'created_at' => now()]);

        Event::listen(Login::class, fn (Login $e) => $log('Login', $e->user->getAuthIdentifier()));
        Event::listen(Logout::class, fn (Logout $e) => $e->user && $log('Logout', $e->user->getAuthIdentifier()));
        LetterType::created(fn (LetterType $t) => $log("Menambah jenis surat #{$t->id}"));
        LetterType::updated(fn (LetterType $t) => $log("Mengubah jenis surat #{$t->id}"));
        LetterType::deleted(fn (LetterType $t) => $log("Menghapus jenis surat #{$t->id}"));

        Gate::define('view-logs', fn (User $user) => $user->isSuperAdmin());
        Gate::define('manage', fn (User $user) => $user->isAdmin());
        Gate::define('manage-users', fn (User $user) => $user->isSuperAdmin());
        Gate::define('manage-types', fn (User $user) => $user->isSuperAdmin()
            || ($user->isAdmin() && DB::table('system_settings')->where('key', 'admin_manage_types')->value('value') !== '0'));
    }
}