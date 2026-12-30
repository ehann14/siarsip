<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $archives = fn () => DB::table('archives')->whereNull('archives.deleted_at')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('archives.uploaded_by', $user->id));
        $withType = fn () => $archives()->join('letter_types', 'letter_types.id', '=', 'archives.letter_type_id');

        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $monthly[$month->format('m/Y')] = $archives()
                ->whereBetween('archives.created_at', [$month, $month->copy()->endOfMonth()])
                ->count();
        }

        return view('beranda', [
            'stats' => [
                'Total arsip' => $archives()->count(),
                'Bulan ini' => end($monthly),
                'Surat masuk' => $withType()->where('letter_types.name', 'Surat Masuk')->count(),
                'Surat keluar' => $withType()->where('letter_types.name', 'Surat Keluar')->count(),
                'Jenis dokumen' => DB::table('letter_types')->count(),
            ],
            'monthly' => $monthly,
            'categories' => $withType()->select('letter_types.name', DB::raw('count(*) as total'))
                ->groupBy('letter_types.name')->orderByDesc('total')->get(),
            'activities' => DB::table('archive_activity_logs as l')
                ->leftJoin('users', 'users.id', '=', 'l.user_id')
                ->whereNotNull('l.archive_id')
                ->when(! $user->isAdmin(), fn ($q) => $q->where('l.user_id', $user->id))
                ->select('users.name', 'l.action', 'l.created_at')
                ->orderByDesc('l.created_at')->limit(5)->get(),
        ]);
    }
}