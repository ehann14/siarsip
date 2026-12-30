<?php
namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', [
            'users' => User::orderBy('name')->paginate(15),
            'roles' => DB::table('roles')->pluck('name', 'id'),
            'adminTypes' => DB::table('system_settings')->where('key', 'admin_manage_types')->value('value') !== '0',
        ]);
    }

    public function create() { return $this->form(new User(['is_active' => true])); }

    public function edit(User $user) { return $this->form($user); }

    public function store(UserRequest $request)
    {
        $user = User::create($request->validated());
        $this->log("Menambah pengguna #{$user->id}");
        return redirect()->route('users.index')->with('success', 'Pengguna ditambahkan.');
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        // Mencegah Super Admin mengunci dirinya sendiri
        if ($user->is($request->user()) && ((int) $data['role_id'] !== (int) $user->role_id || ! $data['is_active'])) {
            return back()->withErrors(['role_id' => 'Peran dan status akun sendiri tidak bisa diubah.'])->withInput();
        }
        $user->update($data);
        // Ganti kata sandi mengakhiri sesi pengguna tersebut di perangkat lain
        if (isset($data['password']) && ! $user->is($request->user())) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }
        $this->log("Mengubah pengguna #{$user->id}");
        return redirect()->route('users.index')->with('success', 'Pengguna diubah.');
    }

    public function destroy(Request $request, User $user)
    {
        $used = DB::table('archives')->where('uploaded_by', $user->id)->exists()
            || DB::table('archive_activity_logs')->where('user_id', $user->id)->exists();
        if ($user->is($request->user()) || $used) {
            return back()->withErrors(['user' => 'Akun sendiri atau akun yang punya riwayat tidak bisa dihapus. Nonaktifkan saja.']);
        }
        $user->delete();
        $this->log("Menghapus pengguna #{$user->id}");
        return back()->with('success', 'Pengguna dihapus.');
    }

    public function typePermission(Request $request)
    {
        DB::table('system_settings')->updateOrInsert(['key' => 'admin_manage_types'], ['value' => $request->boolean('allowed') ? '1' : '0']);
        $this->log('Mengubah izin jenis surat untuk Admin');
        return back()->with('success', 'Izin disimpan.');
    }

    private function form(User $user)
    {
        return view('users.form', ['user' => $user, 'roles' => DB::table('roles')->orderBy('id')->pluck('name', 'id')]);
    }

    private function log(string $action): void
    {
        DB::table('archive_activity_logs')->insert(['user_id' => auth()->id(), 'action' => $action, 'created_at' => now()]);
    }
}