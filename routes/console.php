<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('backup:create', function (\App\Services\BackupService $service) {
    $this->info('Backup dibuat: storage/app/private/backups/'.$service->create());
})->purpose('Membuat backup database dan dokumen');

Artisan::command('backup:restore {file : Path file zip backup}', function (\App\Services\BackupService $service, string $file) {
    if (! is_file($file)) {
        $this->error('File tidak ditemukan.');
        return 1;
    }
    if (! $this->confirm('Seluruh data saat ini akan diganti dengan isi backup. Lanjutkan?')) {
        return 1;
    }
    $this->info('Backup pengaman kondisi sekarang: '.$service->create());
    $service->restore($file);
    $this->info('Pemulihan selesai. Semua pengguna harus masuk ulang.');
})->purpose('Memulihkan database dan dokumen dari backup');