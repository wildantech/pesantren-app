<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role; // <<< Import Model Role kustom Anda
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Tampilkan daftar semua pengguna.
     */
    public function index()
    {
        // Menggunakan relasi 'role' tunggal yang Anda definisikan di model User
        $users = User::with('role')->orderBy('name')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Tampilkan formulir untuk membuat pengguna baru.
     */
    public function create()
    {
        $roles = Role::all(); // Gunakan model Role kustom kamu, bukan Spatie
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Simpan pengguna baru ke dalam penyimpanan (database).
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => $request->role_id,
        ]);

        // Cek role dan buat entri di tabel terkait
        $role = \App\Models\Role::find($request->role_id);
        if ($role) {
            if ($role->name === 'Santri') {
                // Ambil NISN terbesar, lalu +1
                $lastNisn = \App\Models\Santri::max('nisn');
                $newNisn = $lastNisn ? ($lastNisn + 1) : 1;

                \App\Models\Santri::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $user->name,
                    'nisn' => $newNisn,
                    // Tambahkan field lain jika perlu
                ]);
            } elseif ($role->name === 'Ustadz') {
                \App\Models\Ustadz::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $user->name,
                ]);
            } elseif ($role->name === 'Wali Santri') {
                \App\Models\Wali::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $user->name,
                ]);
            }
        }

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail pengguna tertentu.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Tampilkan formulir untuk mengedit pengguna yang sudah ada.
     */
    public function edit(User $user)
    {
        $roles = Role::all(); // Ambil peran kustom Anda
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Perbarui pengguna yang sudah ada di penyimpanan (database).
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'exists:roles,id'], // <<< Validasi untuk role_id
            // 'related_entity_id' => ['nullable', 'integer'],
            // 'related_entity_type' => ['nullable', 'string'],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->role_id = $request->role_id; // <<< Update role_id
        // $user->related_entity_id = $request->related_entity_id;
        // $user->related_entity_type = $request->related_entity_type;
        $user->save();

        // Tidak ada lagi syncRoles() dari Spatie.

        return redirect()->route('admin.users.index')
                         ->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Hapus pengguna dari penyimpanan (database).
     */
    public function destroy(User $user)
    {
        if (auth()->user()->id === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
                         ->with('success', 'Pengguna berhasil dihapus.');
    }
}