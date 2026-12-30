<?php
namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\LetterType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    private const LIMIT = 2000;

    public function index(Request $request)
    {
        [$query, $filter, $title] = $this->report($request);
        $total = (clone $query)->count();

        return view('reports.index', [
            'rows' => $query->limit(self::LIMIT)->get(),
            'total' => $total,
            'limit' => self::LIMIT,
            'filter' => $filter,
            'title' => $title,
            'types' => LetterType::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function csv(Request $request)
    {
        [$query, $filter] = $this->report($request);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            $write = fn (array $row) => fputcsv($out, array_map(
                // Cegah isi sel dijalankan sebagai rumus oleh Excel
                fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : $v, $row
            ), ';', '"', '');
            $write(['Tanggal arsip', 'Nomor surat', 'Nomor registrasi', 'Jenis surat', 'Pemohon', 'Tanggal surat', 'Petugas']);
            foreach ($query->lazy(500) as $a) {
                $write([$a->created_at->format('d/m/Y'), $a->letter_number, $a->registration_number, $a->type->name,
                    $a->applicant_name, $a->letter_date->format('d/m/Y'), $a->uploader->name]);
            }
            fclose($out);
        }, "laporan-arsip-{$filter['period']}-{$filter['date']}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function report(Request $request): array
    {
        $filter = $request->validate([
            'period' => 'nullable|in:harian,bulanan,tahunan', 'date' => 'nullable|date_format:Y-m-d',
            'type' => 'nullable|integer', 'user' => 'nullable|integer',
        ]) + ['period' => 'bulanan', 'date' => now()->format('Y-m-d'), 'type' => null, 'user' => null];

        $date = Carbon::parse($filter['date']);
        [$from, $to, $label] = match ($filter['period']) {
            'harian' => [$date->copy()->startOfDay(), $date->copy()->endOfDay(), $date->format('d/m/Y')],
            'tahunan' => [$date->copy()->startOfYear(), $date->copy()->endOfYear(), $date->format('Y')],
            default => [$date->copy()->startOfMonth(), $date->copy()->endOfMonth(), $date->format('m/Y')],
        };

        $query = Archive::with(['type', 'uploader'])
            ->whereBetween('created_at', [$from, $to])
            ->when($filter['type'], fn ($q, $v) => $q->where('letter_type_id', $v))
            ->when($filter['user'], fn ($q, $v) => $q->where('uploaded_by', $v))
            ->orderBy('created_at')->orderBy('id');

        return [$query, $filter, "Laporan Arsip {$filter['period']} $label"];
    }
}