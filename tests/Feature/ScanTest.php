<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ScanTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_bisa_membuka_scan(): void
    {
        $this->get('/pindai')->assertRedirect('/login');
    }

    public function test_scan_tersimpan_dan_validasi_berjalan(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::first());
        $this->get('/pindai')->assertOk()->assertSee('scan-form');
        $this->get('/arsip/create')->assertOk()->assertSee('name="file"', false);
        $this->postJson('/arsip', [])->assertUnprocessable()->assertJsonValidationErrors(['letter_number', 'file']);
        $this->post('/arsip', [
            'letter_number' => '1/A', 'registration_number' => 'R1', 'applicant_name' => 'Budi',
            'letter_type_id' => DB::table('letter_types')->value('id'), 'letter_date' => '2026-12-30', 'description' => 'Uji',
            'file' => UploadedFile::fake()->createWithContent('scan.pdf', "%PDF-1.4\n%%EOF"),
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonStructure(['url']);
        $this->assertDatabaseCount('archives', 1);
    }
}