<?php
namespace App\Http\Controllers;

use App\Http\Requests\ArchiveRequest;
use App\Models\Archive;
use App\Models\LetterType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ArchiveController extends Controller
{
    public function index(Request $r)
    {
        $f = $r->validate([
            'q' => 'nullable|string|max:100', 'type' => 'nullable|integer', 'from' => 'nullable|date',
            'to' => 'nullable|date', 'month' => 'nullable|date_format:Y-m', 'year' => 'nullable|integer|between:1900,2100',
            'sort' => 'nullable|in:latest,oldest,name',
        ]);
        [$column, $direction] = ['latest' => ['created_at', 'desc'], 'oldest' => ['created_at', 'asc'], 'name' => ['applicant_name', 'asc']][$f['sort'] ?? 'latest'];

        $archives = Archive::with('type')->visibleTo($r->user())
            ->when($f['q'] ?? null, fn ($query, $q) => $query->where(function ($w) use ($q) {
                foreach (['letter_number', 'registration_number', 'applicant_name', 'description'] as $c) {
                    $w->orWhere($c, 'like', "%$q%");
                }
            }))
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('letter_type_id', $v))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('letter_date', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('letter_date', '<=', $v))
            ->when($f['month'] ?? null, fn ($q, $v) => $q->whereYear('letter_date', substr($v, 0, 4))->whereMonth('letter_date', substr($v, 5)))
            ->when($f['year'] ?? null, fn ($q, $v) => $q->whereYear('letter_date', $v))
            ->orderBy($column, $direction)->paginate(15)->withQueryString();

        return view('archives.index', ['archives' => $archives, 'types' => LetterType::orderBy('name')->get()]);
    }

    public function create() { return $this->form(new Archive); }

    public function scan() { return view('archives.scan', ['archive' => new Archive, 'types' => LetterType::orderBy('name')->get()]); }

    public function edit(Archive $archive)
    {
        Gate::authorize('manage');
        return $this->form($archive);
    }

    public function store(ArchiveRequest $r) { return $this->save($r, new Archive, 'Mengunggah arsip'); }

    public function update(ArchiveRequest $r, Archive $archive) { return $this->save($r, $archive, 'Mengedit arsip'); }

    public function show(Archive $archive)
    {
        Gate::authorize('view', $archive);
        $logs = DB::table('archive_activity_logs as l')->leftJoin('users', 'users.id', '=', 'l.user_id')
            ->where('archive_id', $archive->id)->orderByDesc('l.id')->get(['users.name', 'l.action', 'l.created_at']);
        return view('archives.show', compact('archive', 'logs'));
    }

    public function preview(Archive $archive)
    {
        Gate::authorize('view', $archive);
        abort_unless(Storage::disk('local')->exists($archive->file_path), 404);
        return Storage::disk('local')->response($archive->file_path, null, ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store']);
    }

    public function download(Archive $archive)
    {
        Gate::authorize('view', $archive);
        abort_unless(Storage::disk('local')->exists($archive->file_path), 404);
        $this->log($archive, 'Mengunduh arsip');
        return Storage::disk('local')->download($archive->file_path, 'arsip-'.$archive->id.'.'.pathinfo($archive->file_path, PATHINFO_EXTENSION));
    }

    public function destroy(Archive $archive)
    {
        Gate::authorize('manage');
        $archive->delete(); // soft delete: file tetap tersimpan
        $this->log($archive, 'Menghapus arsip');
        return redirect()->route('archives.index')->with('success', 'Arsip dihapus.');
    }

    private function form(Archive $archive)
    {
        return view('archives.form', ['archive' => $archive, 'types' => LetterType::orderBy('name')->get()]);
    }

    private function save(ArchiveRequest $r, Archive $archive, string $action)
    {
        $archive->fill($r->safe()->except('file'));
        if ($r->hasFile('file')) {
            // File lama sengaja tidak dihapus agar bisa dipulihkan
            $path = $r->file('file')->store('archives/'.now()->format('Y/m'), 'local');
            abort_if($path === false, 500, 'File gagal disimpan.');
            $archive->file_path = $path;
        }
        $archive->uploaded_by ??= $r->user()->id;
        DB::transaction(function () use ($archive, $action) {
            $archive->save();
            $this->log($archive, $action);
        });
        if ($r->expectsJson()) {
            session()->flash('success', 'Arsip disimpan.');
            return response()->json(['url' => route('archives.show', $archive)]);
        }
        return redirect()->route('archives.show', $archive)->with('success', 'Arsip disimpan.');
    }

    private function log(Archive $archive, string $action): void
    {
        DB::table('archive_activity_logs')->insert(['user_id' => auth()->id(), 'archive_id' => $archive->id, 'action' => $action, 'created_at' => now()]);
    }
}