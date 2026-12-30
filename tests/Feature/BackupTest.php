<?php
namespace Tests\Feature;

use App\Models\Archive;
use App\Models\User;
use App\Services\BackupService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackupTest extends TestCase
{
    use DatabaseMigrations;

    public function test_backup_lalu_restore_mengembalikan_data_dan_file(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::first());

        $disk = Storage::disk('local');
        $disk->put('archives/uji.pdf', 'isi dokumen');
        $archive = new Archive(['letter_number' => '1', 'registration_number' => 'R1', 'applicant_name' => 'Budi',
            'letter_type_id' => DB::table('letter_types')->value('id'), 'letter_date' => '2026-12-30', 'description' => 'Uji']);
        $archive->file_path = 'archives/uji.pdf';
        $archive->uploaded_by = auth()->id();
        $archive->save();

        $this->post('/backup')->assertRedirect();
        $name = basename($disk->files('backups')[0]);
        $this->get("/backup/$name")->assertOk();

        DB::table('archives')->delete();
        $disk->delete('archives/uji.pdf');
        app(BackupService::class)->restore($disk->path("backups/$name"));

        $this->assertDatabaseHas('archives', ['applicant_name' => 'Budi']);
        $this->assertSame('isi dokumen', $disk->get('archives/uji.pdf'));

        $role = DB::table('roles')->where('name', 'Admin')->value('id');
        $admin = User::create(['name' => 'A', 'username' => 'a', 'password' => 'rahasia123', 'role_id' => $role, 'is_active' => true]);
        $this->actingAs($admin)->get('/backup')->assertForbidden();
        $this->get("/backup/$name")->assertForbidden();
    }
}