# PROJECT: SIARSIP
## Sistem Informasi Arsip Digital Kelurahan

Bertindaklah sebagai Senior Full Stack Developer, Laravel Architect, UI/UX Designer, Database Engineer, dan System Analyst profesional.

Saya ingin membangun aplikasi bernama **SIARSIP (Sistem Informasi Arsip Digital Kelurahan)** dari nol hingga menjadi aplikasi yang lengkap, stabil, aman, responsif, dan siap digunakan secara nyata di lingkungan kantor kelurahan.

Jangan hanya membuat prototype atau tampilan dashboard. Bangun seluruh sistem sampai semua fitur berfungsi, database terintegrasi, proses upload berjalan, kamera dapat digunakan, dan sistem dapat dijalankan melalui jaringan lokal tanpa internet.

---

# 1. TUJUAN PROJECT

Masalah utama yang ingin diselesaikan adalah banyaknya dokumen fisik yang menumpuk di kantor kelurahan setiap bulan setelah proses pelayanan administrasi masyarakat.

Setiap warga yang mengajukan permohonan surat akan menghasilkan dokumen fisik yang perlu disimpan dan diarsipkan.

SIARSIP bertujuan untuk:
- Mendigitalisasi dokumen fisik.
- Mengurangi ketergantungan pada penyimpanan arsip kertas.
- Memudahkan pencarian dokumen lama.
- Menyimpan arsip berdasarkan nomor surat dan nomor registrasi.
- Memudahkan petugas melihat kembali dokumen.
- Menyediakan sistem penyimpanan arsip terpusat.
- Menyediakan riwayat aktivitas pengarsipan.

Sistem digunakan oleh petugas kelurahan melalui komputer maupun smartphone yang terhubung ke jaringan Wi-Fi lokal.

# 2. TEKNOLOGI

Gunakan teknologi berikut:

Backend:
- Laravel 12.
- PHP 8.2 atau versi yang kompatibel.
- MySQL atau MariaDB.
- Laravel Authentication.

Frontend:
- Blade Template.
- Tailwind CSS.
- JavaScript Vanilla.
- Alpine.js jika diperlukan.
- Lucide Icons.

Fitur pemindaian:
- Browser MediaDevices API.
- getUserMedia untuk mengakses kamera.
- Canvas API untuk pemrosesan gambar.
- Library PDF.js untuk preview PDF jika diperlukan.
- Library penggabungan gambar ke PDF yang kompatibel.

Infrastruktur:
- Apache atau Laravel development server untuk pengembangan.
- Apache sebagai server lokal untuk penggunaan.
- MySQL/MariaDB.
- Local file storage.

Jangan menggunakan React atau Next.js. Gunakan Laravel Blade agar aplikasi mudah dipelihara dan dijalankan di komputer kantor.

# 3. KONSEP DESAIN UI/UX

Buat desain dashboard administrasi modern, profesional, minimalis, dan mudah digunakan petugas kelurahan.

Inspirasi desain:
- Modern government administration dashboard.
- Enterprise document management system.
- Clean SaaS dashboard.

Palet warna:

- Primary: #1E40AF
- Secondary: #3B82F6
- Dark: #0F172A
- Background: #F8FAFC
- Surface: #FFFFFF
- Text: #1E293B
- Muted: #64748B
- Border: #E2E8F0

Ketentuan desain:
- Sidebar navigasi.
- Header dengan informasi pengguna.
- Dashboard menggunakan statistik dan visualisasi sederhana.
- Tabel data modern.
- Form mudah digunakan.
- Modal konfirmasi.
- Toast notification.
- Loading state.
- Empty state.
- Responsive untuk desktop, tablet, dan smartphone.
- Sidebar menjadi navigasi mobile yang sesuai.
- Gunakan tipografi profesional.
- Hindari tampilan yang terlalu ramai.
- Konsisten pada seluruh halaman.

Semua teks antarmuka menggunakan Bahasa Indonesia.

# 4. STRUKTUR MODUL

Buat modul berikut:

## A. Dashboard

Tampilkan:
- Total seluruh arsip.
- Jumlah arsip bulan ini.
- Jumlah surat masuk.
- Jumlah surat keluar.
- Jumlah jenis dokumen.
- Aktivitas pengarsipan terbaru.
- Grafik pertumbuhan arsip bulanan.
- Ringkasan kategori dokumen.

Semua statistik harus mengambil data asli dari database.

## B. Manajemen Arsip

Ini merupakan fitur utama aplikasi.

Petugas dapat:
- Menambahkan arsip baru.
- Mengunggah dokumen.
- Memotret dokumen menggunakan kamera HP.
- Mengedit informasi arsip.
- Melihat detail arsip.
- Melihat preview dokumen.
- Mengunduh dokumen.
- Menghapus arsip dengan konfirmasi.
- Melihat riwayat aktivitas arsip.

Setiap arsip wajib mempunyai metadata:

1. Nomor surat.
2. Nomor registrasi.
3. Jenis surat.
4. Nama pemohon atau pihak terkait.
5. Tanggal surat.
6. Tanggal pengarsipan.
7. Perihal atau keterangan.
8. File dokumen.
9. Petugas pengunggah.

Nomor surat dan nomor registrasi wajib diisi.

Buat validasi agar kombinasi nomor surat dan identitas registrasi tidak menghasilkan data arsip yang membingungkan atau duplikat yang tidak disengaja.

## C. Fitur Scan Dokumen

Buat halaman khusus pemindaian dokumen yang terinspirasi dari CamScanner.

Fitur:

- Membuka kamera smartphone.
- Memilih kamera depan atau belakang jika tersedia.
- Mengambil foto dokumen.
- Preview hasil foto.
- Crop dokumen.
- Rotasi gambar.
- Mengulang pengambilan foto.
- Mengambil beberapa halaman sekaligus.
- Mengatur urutan halaman.
- Menghapus halaman.
- Menggabungkan beberapa halaman menjadi satu PDF.
- Mengunggah hasil scan ke server.

Alur:

1. Petugas membuka menu Scan Dokumen.
2. Sistem meminta izin kamera.
3. Petugas memotret dokumen.
4. Sistem menampilkan preview.
5. Petugas dapat melakukan crop dan rotasi.
6. Petugas dapat menambahkan halaman berikutnya.
7. Petugas menyelesaikan pemindaian.
8. Sistem menampilkan form metadata arsip.
9. Petugas mengisi nomor surat, nomor registrasi, jenis surat, nama pemohon, tanggal, dan keterangan.
10. Petugas menyimpan arsip.
11. Dokumen tersimpan di server lokal.

PENTING:
Jangan menganggap fitur scan selesai hanya karena kamera berhasil dibuka. Pastikan proses pengambilan foto, pemrosesan, pembuatan PDF, validasi, dan penyimpanan benar-benar berfungsi.

Jika kamera tidak tersedia, sediakan alternatif upload PDF atau gambar dari perangkat.

## D. Kategori / Jenis Surat

Buat CRUD jenis surat.

Contoh kategori:
- Surat Keterangan Domisili.
- Surat Keterangan Usaha.
- Surat Pengantar.
- Surat Keterangan Tidak Mampu.
- Surat Keterangan Kelahiran.
- Surat Keterangan Kematian.
- Surat Pindah.
- Surat Masuk.
- Surat Keluar.
- Dokumen lainnya.

Kategori harus dapat ditambahkan dan diubah oleh administrator.

## E. Pencarian Arsip

Buat pencarian arsip dengan kemampuan:

- Berdasarkan nomor surat.
- Berdasarkan nomor registrasi.
- Berdasarkan nama pemohon.
- Berdasarkan jenis surat.
- Berdasarkan tanggal.
- Berdasarkan bulan.
- Berdasarkan tahun.
- Berdasarkan kata kunci.

Sediakan filter kombinasi, pagination, dan pengurutan data.

Pencarian harus mengambil data langsung dari database dan tetap optimal ketika jumlah arsip sudah ribuan.

## F. Detail Arsip

Setiap arsip mempunyai halaman detail yang menampilkan:

- Nomor surat.
- Nomor registrasi.
- Jenis surat.
- Nama pemohon.
- Tanggal surat.
- Tanggal upload.
- Keterangan.
- Petugas pengunggah.
- Preview dokumen.

Sediakan tombol download dan kembali ke daftar arsip.

## G. Manajemen Pengguna

Buat autentikasi dan pengelolaan pengguna.

Role:

1. Super Admin:
   - Akses seluruh fitur.
   - Mengelola pengguna.
   - Mengelola kategori.
   - Mengelola arsip.
   - Mengakses laporan.
   - Mengakses log aktivitas.
   - Mengelola pengaturan sistem.

2. Admin:
   - Mengelola arsip.
   - Mengelola kategori jika diizinkan.
   - Melihat laporan.
   - Melakukan pencarian.

3. Petugas:
   - Mengunggah arsip.
   - Melakukan pemindaian.
   - Melihat arsip sesuai hak akses.
   - Melihat detail dokumen.

Implementasikan middleware dan otorisasi menggunakan Laravel Policies atau Gate.

Jangan hanya menyembunyikan tombol berdasarkan role. Semua endpoint harus dilindungi di backend.

## H. Laporan Arsip

Buat laporan berdasarkan:
- Harian.
- Bulanan.
- Tahunan.
- Jenis surat.
- Petugas pengunggah.

Sediakan:
- Preview laporan.
- Export PDF.
- Export Excel jika diperlukan.

Laporan harus menggunakan data database yang sebenarnya.

## I. Log Aktivitas

Catat aktivitas penting:

- Login.
- Logout.
- Upload arsip.
- Edit arsip.
- Hapus arsip.
- Download arsip.
- Perubahan kategori.
- Perubahan pengguna.

Catat:
- Pengguna.
- Aktivitas.
- Waktu.
- Data yang berkaitan.

Log aktivitas hanya dapat diakses oleh role yang berwenang.

# 5. DATABASE DESIGN

Rancang database secara terstruktur dan normal.

Minimal buat tabel:

1. users
2. roles
3. archives
4. letter_types
5. archive_activity_logs
6. system_settings

Tambahkan tabel lain jika memang diperlukan.

Ketentuan:
- Gunakan foreign key.
- Index untuk nomor surat, nomor registrasi, tanggal, dan jenis surat.
- Relasi Eloquent yang tepat.
- Migration lengkap.
- Seeder untuk role dan akun awal.
- Factory jika diperlukan.

Jangan menyimpan file dokumen langsung sebagai BLOB di database.

Simpan file pada private storage Laravel dan simpan path-nya di database.

# 6. KEAMANAN

Karena sistem menyimpan dokumen administrasi warga, keamanan harus menjadi prioritas.

Implementasikan:

- Authentication.
- Authorization berdasarkan role.
- CSRF protection.
- Validasi file.
- Pembatasan ukuran file.
- Validasi MIME type.
- Nama file yang aman dan unik.
- Private file storage.
- Download melalui controller yang memeriksa hak akses.
- Proteksi terhadap akses dokumen tanpa login.
- Validasi input backend.
- Proteksi mass assignment.
- Audit log.
- Konfirmasi sebelum menghapus dokumen.
- Pencegahan akses langsung terhadap file arsip.

Jangan menampilkan informasi pribadi warga kepada pengguna yang tidak berhak.

# 7. SISTEM OFFLINE / LOCAL NETWORK

SIARSIP harus dapat digunakan tanpa internet.

Konsep infrastruktur:

Satu komputer menjadi server utama yang menjalankan Laravel, MySQL, dan menyimpan semua dokumen.

Perangkat lain mengakses server melalui router Wi-Fi lokal.

Contoh:

Server:
192.168.1.10

URL aplikasi:
http://192.168.1.10

Semua komputer dan smartphone yang terhubung ke jaringan lokal dapat mengakses aplikasi.

Ketentuan:

- Tidak menggunakan API eksternal.
- Tidak bergantung pada CDN saat runtime.
- Seluruh CSS, JavaScript, font, dan library disimpan secara lokal.
- Database berada di komputer server.
- File arsip berada di komputer server.
- Tidak membutuhkan koneksi internet untuk fungsi utama.
- Pastikan server memiliki IP lokal yang stabil.
- Siapkan konfigurasi HTTPS lokal agar fitur kamera browser dapat digunakan melalui smartphone.
- Jangan menganggap penggunaan Wi-Fi otomatis berarti aplikasi sudah offline. Pastikan seluruh dependensi runtime benar-benar lokal.

Buat dokumentasi instalasi dan konfigurasi server lokal.

# 8. BACKUP DAN RESTORE

Buat sistem backup database dan file dokumen.

Fitur:
- Backup database.
- Backup file arsip.
- Download backup.
- Restore database melalui prosedur administrator.
- Dokumentasi pemulihan sistem.

Pastikan backup mencakup database dan dokumen agar data tidak terpisah.

Jangan menghapus backup lama secara otomatis tanpa kebijakan retensi yang jelas.

# 9. STRUKTUR PROJECT

Gunakan struktur Laravel yang rapi.

Pisahkan:
- Controllers.
- Models.
- Requests.
- Services.
- Policies.
- Middleware.
- Views.
- Components.
- Routes.
- Migrations.
- Seeders.

Hindari menumpuk seluruh logika aplikasi dalam controller.

Gunakan Form Request untuk validasi.

Gunakan Service Class untuk proses yang kompleks seperti:
- DocumentUploadService.
- DocumentScanService jika dibutuhkan.
- ArchiveService.
- BackupService.
- ActivityLogService.

# 10. TAHAPAN PENGERJAAN

Kerjakan project secara bertahap.

PHASE 1 — PROJECT INITIALIZATION
- Periksa lingkungan PHP, Composer, Node.js, dan database.
- Buat project Laravel bernama siarsip.
- Konfigurasikan database.
- Siapkan environment.
- Siapkan struktur folder.
- Pastikan aplikasi berjalan.

PHASE 2 — DATABASE & AUTHENTICATION
- Buat migration.
- Buat model dan relasi.
- Buat role.
- Implementasikan login dan logout.
- Implementasikan middleware.
- Buat seeder.

PHASE 3 — UI FOUNDATION
- Buat layout utama.
- Buat sidebar.
- Buat navbar.
- Buat komponen UI.
- Buat responsive layout.
- Buat halaman dashboard.

PHASE 4 — ARCHIVE MANAGEMENT
- CRUD arsip.
- CRUD kategori.
- Upload file.
- Validasi.
- Preview dokumen.
- Download.
- Pencarian dan filter.

PHASE 5 — DOCUMENT SCANNER
- Integrasi kamera.
- Capture foto.
- Preview.
- Crop.
- Rotasi.
- Multi-page scanning.
- Generate PDF.
- Upload hasil scan.
- Integrasi metadata.

PHASE 6 — USER MANAGEMENT
- CRUD pengguna.
- Role management.
- Permission.
- Proteksi endpoint.

PHASE 7 — REPORTS & ACTIVITY LOG
- Dashboard statistik.
- Laporan.
- Export PDF.
- Export Excel.
- Audit log.

PHASE 8 — BACKUP & RESTORE
- Backup database.
- Backup dokumen.
- Restore.
- Dokumentasi.

PHASE 9 — TESTING & SECURITY
- Test authentication.
- Test authorization.
- Test upload.
- Test scan.
- Test pencarian.
- Test download.
- Test backup.
- Test multi-user.
- Periksa keamanan file.
- Perbaiki seluruh bug yang ditemukan.

PHASE 10 — DEPLOYMENT
- Konfigurasi Apache.
- Konfigurasi server lokal.
- Konfigurasi IP.
- Konfigurasi HTTPS lokal.
- Konfigurasi storage.
- Dokumentasi instalasi.
- Dokumentasi penggunaan.
- Dokumentasi backup dan restore.

# 11. STANDAR KUALITAS

Ikuti standar berikut:

1. Jangan membuat tombol yang tidak memiliki fungsi.
2. Jangan membuat data statistik palsu.
3. Jangan menggunakan data dummy pada sistem produksi.
4. Semua form harus memiliki validasi.
5. Semua proses penyimpanan harus terhubung dengan database.
6. Semua fitur harus dapat digunakan.
7. Semua halaman harus responsif.
8. Jangan mengulang kode secara tidak perlu.
9. Gunakan clean code.
10. Pastikan tidak ada error pada route, controller, model, migration, maupun view.
11. Jangan menghilangkan fitur yang sudah selesai ketika mengerjakan fase berikutnya.
12. Pertahankan konsistensi desain.
13. Jangan mengklaim fitur selesai sebelum diuji.
14. Gunakan Bahasa Indonesia untuk UI.
15. Pastikan seluruh fitur inti bisa bekerja tanpa internet.

# 12. CARA KERJA AI CODING AGENT

Kerjakan langsung pada filesystem project.

Jangan hanya memberikan contoh kode atau tutorial. Buat file-file yang dibutuhkan secara langsung.

Sebelum mengubah file:
- Periksa struktur project.
- Periksa versi Laravel.
- Periksa konfigurasi yang sudah ada.
- Jangan menimpa konfigurasi penting tanpa alasan.

Setelah setiap fase:
- Jalankan pemeriksaan kode.
- Jalankan migration.
- Jalankan test yang relevan.
- Periksa error.
- Perbaiki error sebelum lanjut.

Jika satu fase selesai, lanjutkan ke fase berikutnya secara sistematis.

Jika terjadi kendala:
- Identifikasi penyebab.
- Cari solusi yang kompatibel.
- Jangan menghapus fitur hanya untuk menghilangkan error.
- Dokumentasikan perubahan penting.

Jangan berhenti hanya setelah membuat dashboard.

# 13. DEFINITION OF DONE

SIARSIP dinyatakan selesai jika:

- Aplikasi bisa dijalankan.
- Login dan role berjalan.
- Dashboard menampilkan data sebenarnya.
- CRUD arsip berfungsi.
- CRUD kategori berfungsi.
- Upload dokumen berfungsi.
- Scan kamera HP berfungsi melalui HTTPS lokal.
- Multi-page scan berfungsi.
- Generate PDF berfungsi.
- Metadata arsip tersimpan.
- Pencarian arsip berfungsi.
- Preview dan download berfungsi.
- Hak akses dokumen berjalan.
- Laporan berfungsi.
- Log aktivitas berfungsi.
- Backup dan restore telah diuji.
- Aplikasi dapat diakses beberapa perangkat melalui Wi-Fi lokal.
- Fitur utama tetap berfungsi tanpa internet.
- Tidak ada error kritis yang belum diselesaikan.
- Dokumentasi instalasi dan penggunaan tersedia.

# INSTRUKSI AKHIR

Mulai pembangunan SIARSIP dari nol.

Jangan langsung membuat semua file secara asal. Analisis terlebih dahulu kebutuhan, arsitektur, database, dan dependensi.

Kemudian kerjakan setiap fase secara berurutan sampai selesai.

Prioritaskan aplikasi yang benar-benar berfungsi, aman, mudah digunakan, dan siap diterapkan di lingkungan kelurahan.

Nama aplikasi: SIARSIP
Kepanjangan: Sistem Informasi Arsip Digital Kelurahan

Mulai dari PHASE 1 dan lanjutkan hingga PHASE 10 tanpa melewatkan pengujian setiap fase.

superadmin : Lfa3uWo31rKl
