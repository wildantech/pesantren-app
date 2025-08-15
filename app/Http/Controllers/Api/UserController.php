<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource; // Impor UserResource
use Illuminate\Support\Facades\Hash; // Untuk update password jika diperlukan
use Illuminate\Validation\Rule; // Untuk validasi unique email saat update

class UserController extends Controller
{
    /**
     * Display a listing of the users (Admin only).
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        // Hanya admin yang bisa mengakses ini (sudah dilindungi middleware role)
        $users = User::latest()->paginate(10);
        return UserResource::collection($users);
    }

    /**
     * Store a newly created user (Admin only).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:admin,ustadz,santri,wali santri,staf_keuangan',
            // Tambahkan validasi untuk kolom tambahan di tabel users
            'nama_lengkap' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:50|unique:users,nip',
            'tanggal_lahir' => 'nullable|date',
            'tempat_lahir' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'status_aktif' => 'boolean',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nama_lengkap' => $request->nama_lengkap,
            'nip' => $request->nip,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'status_aktif' => $request->has('status_aktif') ? $request->status_aktif : true,
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'data' => new UserResource($user)
        ], 201);
    }

    /**
     * Display the specified user (Admin only).
     *
     * @param  \App\Models\User  $user
     * @return \App\Http\Resources\UserResource
     */
    public function show(User $user)
    {
        return new UserResource($user);
    }

    /**
     * Update the specified user (Admin only).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id), // Abaikan email user saat ini
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string|in:admin,ustadz,santri,wali santri,staf_keuangan',
            // Tambahkan validasi untuk kolom tambahan
            'nama_lengkap' => 'nullable|string|max:255',
            'nip' => ['nullable', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'tanggal_lahir' => 'nullable|date',
            'tempat_lahir' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'status_aktif' => 'boolean',
        ]);

        $data = $request->all();
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']); // Jangan update password jika kosong
        }
        $data['status_aktif'] = $request->has('status_aktif') ? $request->status_aktif : false; // Handle checkbox

        $user->update($data);

        return response()->json([
            'message' => 'User updated successfully',
            'data' => new UserResource($user)
        ]);
    }

    /**
     * Remove the specified user (Admin only).
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'User deleted successfully'], 200);
    }

    /**
     * Update the profile of the authenticated user.
     * Endpoint: PATCH /api/profile
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user(); // Mendapatkan user yang sedang login

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            // Password tidak wajib di update profile
            'password' => 'nullable|string|min:8|confirmed',
            // Validasi untuk kolom tambahan di profil
            'nama_lengkap' => 'nullable|string|max:255',
            'nip' => ['nullable', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'tanggal_lahir' => 'nullable|date',
            'tempat_lahir' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            // 'status_aktif' tidak diupdate di profile pribadi
        ]);

        $data = $request->all();
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']); // Jangan update password jika kosong
        }

        $user->update($data);

        return response()->json([
            'message' => 'Profile updated successfully',
            'data' => new UserResource($user)
        ]);
    }

    /**
     * Delete the authenticated user's account.
     * Endpoint: DELETE /api/profile
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyProfile(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password', // Membutuhkan password saat ini
        ]);

        $user = $request->user();
        $user->delete();

        return response()->json(['message' => 'Account deleted successfully'], 200);
    }


    /**
     * Get admin dashboard data.
     * Endpoint: GET /api/admin/dashboard
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function adminDashboard(Request $request)
    {
        // Contoh data dashboard admin
        $totalUsers = User::count();
        $totalSantri = User::where('role', 'santri')->count();
        $totalUstadz = User::where('role', 'ustadz')->count();
        $totalKelas = Kelas::count();
        // Anda bisa menambahkan query lain untuk data dashboard yang relevan

        return response()->json([
            'message' => 'Admin dashboard data',
            'data' => [
                'total_users' => $totalUsers,
                'total_santri' => $totalSantri,
                'total_ustadz' => $totalUstadz,
                'total_kelas' => $totalKelas,
                // ... data lain
            ]
        ]);
    }
}
