# Backup dan Restore SIARSIP

## Membuat backup
- Lewat aplikasi: menu **Backup** (Super Admin), lalu **Buat backup sekarang** dan unduh.
- Lewat terminal: `php artisan backup:create`

File tersimpan di `storage/app/private/backups`. Salin rutin ke flashdisk atau hard disk lain.
Backup lama tidak dihapus otomatis.

## Memulihkan
Jalankan di komputer server, dari folder proyek:

    php artisan down
    php artisan backup:restore "D:\backup\nama-file.zip"
    php artisan up

Perintah restore membuat backup pengaman lebih dulu. Jika pemulihan gagal, jangan jalankan `up`
sebelum masalahnya selesai.

## Komputer server baru
1. Pasang aplikasi dan isi `.env`.
2. `php artisan migrate`
3. Jalankan perintah restore di atas. Akun lama ikut pulih.

Versi aplikasi saat restore harus memiliki struktur tabel yang sama dengan saat backup dibuat.
`.env` tidak ikut di-backup, simpan salinannya sendiri.