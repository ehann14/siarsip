<?php
namespace App\Http\Controllers;

use App\Services\BackupService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    public function index()
    {
        $disk = Storage::disk('local');
        $backups = collect($disk->files('backups'))
            ->filter(fn ($f) => str_ends_with($f, '.zip'))
            ->sortDesc()
            ->map(fn ($f) => ['name' => basename($f), 'size' => round($disk->size($f) / 1048576, 2)]);

        return view('backups.index', compact('backups'));
    }

    public function store(BackupService $service)
    {
        $name = $service->create();
        $this->log('Membuat backup');
        return back()->with('success', "Backup $name dibuat.");
    }

    public function download(string $name)
    {
        abort_unless(Storage::disk('local')->exists("backups/$name"), 404);
        $this->log('Mengunduh backup');
        return Storage::disk('local')->download("backups/$name");
    }

    private function log(string $action): void
    {
        DB::table('archive_activity_logs')->insert(['user_id' => auth()->id(), 'action' => $action, 'created_at' => now()]);
    }
}