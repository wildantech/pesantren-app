<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Santri; // Pastikan ini diimpor jika digunakan
use App\Models\Wali;   // Pastikan ini diimpor jika digunakan
use App\Models\Role; // Pastikan ini diimpor jika digunakan di register

class AuthController extends Controller
{
    /**
     * Register a new user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_name' => 'required|string|in:Santri,Ustadz,Wali Santri,Admin', // Menggunakan role_name
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Temukan Role berdasarkan nama
        $role = Role::where('name', $request->role_name)->first();

        if (!$role) {
            return response()->json(['message' => 'Role tidak valid.'], 400);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => $role->id, // Assign role_id
        ]);

        // Jika role adalah Santri, buat entri Santri baru
        if ($request->role_name === 'Santri') {
            Santri::create([
                'user_id' => $user->id,
                'nama_lengkap' => $request->name,
                'nis' => 'S' . str_pad($user->id, 7, '0', STR_PAD_LEFT), // Contoh NIS otomatis
                // Tambahkan kolom default lainnya untuk santri
            ]);
        } elseif ($request->role_name === 'Wali Santri') {
            Wali::create([
                'user_id' => $user->id,
                'nama_lengkap' => $request->name,
                // Tambahkan kolom default lainnya untuk wali
            ]);
        }
        // Tambahkan logika untuk Ustadz atau Admin jika diperlukan

        // Muat relasi role agar 'role' object tersedia
        $user->load('role'); 

        $token = $user->createToken('auth_token')->plainTextToken;

        // Ambil nama peran menggunakan accessor getRoleNameAttribute()
        $roleName = $user->getRoleNameAttribute() ?? 'Unknown';

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user, // User object sekarang akan menyertakan role object
            'token' => [ // Mengembalikan token sebagai objek dengan plainTextToken
                'plainTextToken' => $token,
            ],
            'role' => $roleName, // Mengembalikan nama peran sebagai string langsung
        ], 201);
    }

    /**
     * Authenticate the user and return the token.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = Auth::user();
        // PENTING: Muat relasi 'role' (singular) untuk user agar tersedia di objek user
        $user->load('role'); 

        // Ambil plainTextToken langsung
        $token = $user->createToken('auth_token')->plainTextToken;

        // Ambil nama peran dari relasi role yang sudah dimuat
        $roleName = $user->role ? $user->role->name : 'Unknown';

        return response()->json([
            'message' => 'Login successful',
            'user' => $user, // Objek user sekarang menyertakan relasi role (objek)
            'token' => $token, // <-- PENTING: Mengembalikan token sebagai STRING langsung
            'role' => $roleName, // Mengembalikan nama peran sebagai string langsung
        ]);
    }
    /**
     * Logout user (Revoke the token).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }
}
