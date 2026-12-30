<?php
namespace Tests\Feature;

use App\Models\Archive;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReportLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_excel_dan_log(): void
    {
        $this->seed(DatabaseSeeder::class);
        $super = User::first();
        $super->update(['password' => 'rahasia123']);

        $this->post('/login', ['username' => 'superadmin', 'password' => 'rahasia123']);
        $this->assertDatabaseHas('archive_activity_logs', ['action' => 'Login', 'user_id' => $super->id]);

        $archive = new Archive(['letter_number' => '=1+1', 'registration_number' => 'R1', 'applicant_name' => 'Budi',
            'letter_type_id' => DB::table('letter_types')->value('id'), 'letter_date' => '2026-12-30', 'description' => 'Uji']);
        $archive->file_path = 'x.pdf';
        $archive->uploaded_by = $super->id;
        $archive->save();

        $this->get('/laporan')->assertOk()->assertSee('Budi');
        $this->get('/laporan?period=harian&date=2000-01-01')->assertOk()->assertDontSee('Budi');
        $this->assertStringContainsString("'=1+1", $this->get('/laporan/excel')->assertOk()->streamedContent());
        $this->post('/jenis-surat', ['name' => 'Jenis Uji']);
        $this->get('/log-aktivitas')->assertOk()->assertSee('Menambah jenis surat');
        $this->post('/logout');
        $this->assertDatabaseHas('archive_activity_logs', ['action' => 'Logout']);

        $role = DB::table('roles')->where('name', 'Petugas')->value('id');
        $staff = User::create(['name' => 'P', 'username' => 'p', 'password' => 'rahasia123', 'role_id' => $role, 'is_active' => true]);
        $this->actingAs($staff)->get('/laporan')->assertForbidden();
        $this->get('/laporan/excel')->assertForbidden();
        $this->get('/log-aktivitas')->assertForbidden();
    }
}