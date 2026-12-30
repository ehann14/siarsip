<?php
namespace Tests\Feature;

use App\Models\Archive;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UserAccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create(['name' => $role, 'username' => uniqid('u'), 'password' => 'rahasia123', 'is_active' => true,
            'role_id' => DB::table('roles')->where('name', $role)->value('id')]);
    }

    public function test_hak_akses_per_peran(): void
    {
        $this->seed(DatabaseSeeder::class);
        $super = $this->user('Super Admin');
        $admin = $this->user('Admin');
        $staff = $this->user('Petugas');
        $archive = new Archive(['letter_number' => 'RAHASIA-1', 'registration_number' => 'R1', 'applicant_name' => 'Budi',
            'letter_type_id' => DB::table('letter_types')->value('id'), 'letter_date' => '2026-12-30', 'description' => 'Uji']);
        $archive->file_path = 'x.pdf';
        $archive->uploaded_by = $admin->id;
        $archive->save();

        $this->actingAs($staff);
        $this->get('/pengguna')->assertForbidden();
        $this->post('/pengguna', [])->assertForbidden();
        $this->get('/jenis-surat')->assertForbidden();
        $this->get('/arsip')->assertOk()->assertDontSee('RAHASIA-1');
        foreach (['', '/preview', '/unduh', '/edit'] as $path) {
            $this->get("/arsip/{$archive->id}{$path}")->assertForbidden();
        }
        $this->get('/')->assertOk();

        $this->actingAs($admin)->get('/pengguna')->assertForbidden();
        $this->get('/jenis-surat')->assertOk();

        $this->actingAs($super)->get('/pengguna')->assertOk();
        $this->get('/pengguna/create')->assertOk();
        $this->get("/pengguna/{$staff->id}/edit")->assertOk();
        $this->post('/pengguna/izin-kategori');
        $this->post('/pengguna', ['name' => 'Ani', 'username' => 'ani', 'role_id' => $staff->role_id, 'is_active' => 1,
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])->assertSessionHasNoErrors();
        $this->put("/pengguna/{$super->id}", ['name' => 'S', 'username' => 's', 'role_id' => $super->role_id, 'is_active' => 0])
            ->assertSessionHasErrors('role_id');
        $this->actingAs($admin)->get('/jenis-surat')->assertForbidden();

        $staff->update(['is_active' => false]);
        $this->actingAs($staff)->get('/')->assertRedirect('/login');
    }
}