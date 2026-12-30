<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityLogController extends Controller
{
    public function __invoke(Request $request)
    {
        $filter = $request->validate(['user' => 'nullable|integer', 'date' => 'nullable|date_format:Y-m-d']);

        $logs = DB::table('archive_activity_logs as l')
            ->leftJoin('users', 'users.id', '=', 'l.user_id')
            ->leftJoin('archives', 'archives.id', '=', 'l.archive_id')
            ->when($filter['user'] ?? null, fn ($q, $v) => $q->where('l.user_id', $v))
            ->when($filter['date'] ?? null, fn ($q, $v) => $q->whereDate('l.created_at', $v))
            ->orderByDesc('l.id')
            ->select('users.name', 'l.action', 'l.created_at', 'archives.letter_number')
            ->paginate(30)->withQueryString();

        return view('logs.index', ['logs' => $logs, 'users' => User::orderBy('name')->get()]);
    }
}