<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Super Admin', 'Admin', 'Petugas'] as $name) {
            DB::table('roles')->updateOrInsert(['name' => $name]);
        }
        foreach (['Surat Keterangan Domisili','Surat Keterangan Usaha','Surat Pengantar','Surat Keterangan Tidak Mampu','Surat Keterangan Kelahiran','Surat Keterangan Kematian','Surat Pindah','Surat Masuk','Surat Keluar','Dokumen Lainnya'] as $name) {
            DB::table('letter_types')->updateOrInsert(['name' => $name]);
        }
        if (! DB::table('users')->where('username', 'superadmin')->exists()) {
            $password = Str::password(12, symbols: false);
            DB::table('users')->insert([
                'role_id' => DB::table('roles')->where('name', 'Super Admin')->value('id'),
                'name' => 'Super Admin', 'username' => 'superadmin',
                'password' => Hash::make($password),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->command->warn("Login: superadmin / $password (catat sekarang)");
        }
    }
}