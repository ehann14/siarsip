<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

class BackupService
{
    // Urutan mengikuti foreign key: induk lebih dulu
    private const TABLES = ['roles', 'users', 'letter_types', 'archives', 'archive_activity_logs', 'system_settings'];

    public function create(): string
    {
        set_time_limit(0);
        $disk = Storage::disk('local');
        $disk->makeDirectory('backups');
        $name = 'backup-'.now()->format('Ymd-His').'-'.Str::lower(Str::random(4)).'.zip';

        $zip = new ZipArchive;
        if ($zip->open($disk->path("backups/$name"), ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
            throw new RuntimeException('File backup tidak bisa dibuat.');
        }

        $temps = [];
        try {
            DB::transaction(function () use ($zip, &$temps) {
                foreach (self::TABLES as $table) {
                    $temps[] = $temp = tempnam(sys_get_temp_dir(), 'bak');
                    $out = fopen($temp, 'w');
                    foreach (DB::table($table)->cursor() as $row) {
                        fwrite($out, json_encode($row, JSON_THROW_ON_ERROR)."\n");
                    }
                    fclose($out);
                    $zip->addFile($temp, "database/$table.jsonl");
                }
            });
            foreach ($disk->allFiles('archives') as $file) {
                $zip->addFile($disk->path($file), "files/$file");
            }
            $zip->addFromString('manifest.json', json_encode(['app' => 'SIARSIP', 'created_at' => now()->toIso8601String()]));
            if (! $zip->close()) {
                throw new RuntimeException('Backup gagal ditulis. Periksa sisa ruang disk.');
            }
        } finally {
            array_map('unlink', $temps);
        }

        return $name;
    }

    public function restore(string $path): void
    {
        set_time_limit(0);
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            throw new RuntimeException('File backup tidak bisa dibuka.');
        }
        // Periksa kelengkapan sebelum mengubah apa pun
        foreach (['manifest.json', ...array_map(fn ($t) => "database/$t.jsonl", self::TABLES)] as $entry) {
            if ($zip->locateName($entry) === false) {
                throw new RuntimeException("Backup tidak lengkap: $entry tidak ada.");
            }
        }

        $disk = Storage::disk('local');
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->getNameIndex($i);
            if (! str_starts_with($entry, 'files/archives/') || str_contains($entry, '..') || str_ends_with($entry, '/')) {
                continue;
            }
            $stream = $zip->getStream($entry);
            if (! $stream || ! $disk->writeStream(substr($entry, 6), $stream)) {
                throw new RuntimeException("Gagal memulihkan file $entry.");
            }
            fclose($stream);
        }

        Schema::withoutForeignKeyConstraints(function () use ($zip) {
            DB::transaction(function () use ($zip) {
                foreach (array_reverse(self::TABLES) as $table) {
                    DB::table($table)->delete();
                }
                foreach (self::TABLES as $table) {
                    $stream = $zip->getStream("database/$table.jsonl");
                    while (($line = fgets($stream)) !== false) {
                        DB::table($table)->insert(json_decode($line, true, 512, JSON_THROW_ON_ERROR));
                    }
                    fclose($stream);
                }
                DB::table('sessions')->delete();
            });
        });
        $zip->close();
    }
}