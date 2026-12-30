<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_file_palsu_duplikat_dan_jenis_bawaan_ditolak(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::first());

        $path = tempnam(sys_get_temp_dir(), 'x');
        file_put_contents($path, '<?php echo 1;');
        $data = ['letter_number' => '1', 'registration_number' => 'R1', 'applicant_name' => 'Budi',
            'letter_type_id' => DB::table('letter_types')->value('id'), 'letter_date' => '2026-12-30', 'description' => 'Uji'];
        $this->postJson('/arsip', $data + ['file' => new UploadedFile($path, 'palsu.pdf', null, null, true)])
            ->assertJsonValidationErrors('file');

        $pdf = fn () => UploadedFile::fake()->createWithContent('a.pdf', "%PDF-1.4\n%%EOF");
        $this->postJson('/arsip', $data + ['file' => $pdf()])->assertOk();
        $this->postJson('/arsip', $data + ['file' => $pdf()])->assertJsonValidationErrors('letter_number');

        $locked = DB::table('letter_types')->where('name', 'Surat Masuk')->value('id');
        $this->delete("/jenis-surat/$locked")->assertSessionHasErrors('name');
        $this->get('/')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['username' => 'x', 'password' => 'y'])->assertSessionHasErrors();
        }
        $this->post('/login', ['username' => 'x', 'password' => 'y'])->assertStatus(429);
    }
}