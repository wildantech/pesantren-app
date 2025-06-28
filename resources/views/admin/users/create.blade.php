@extends('layouts.app') {{-- Pastikan Anda memiliki layout 'app' --}}

@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <h1 class="mb-4">Tambah Pengguna Baru</h1>

        <div class="card shadow-sm">
            <div class="card-header">
                Form Pengguna Baru
            </div>
            <div class="card-body">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf {{-- Token CSRF untuk keamanan --}}

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Pengguna</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <div class="mb-3">
                        <label for="role_id" class="form-label">Pilih Peran</label>
                        {{-- Select box untuk memilih peran berdasarkan ID dari tabel roles kustom --}}
                        <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required>
                            <option value="">-- Pilih Peran --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('role_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Pilih satu peran yang sesuai untuk pengguna ini.</div>
                    </div>

                    {{-- Catatan: Untuk 'related_entity_id' dan 'related_entity_type', Anda mungkin perlu logika JavaScript --}}
                    {{-- di sini untuk menampilkan input yang relevan berdasarkan 'role_id' yang dipilih. --}}
                    {{-- Misalnya, jika 'Santri' dipilih, muncul dropdown Santri yang sudah ada. --}}
                    {{-- Untuk saat ini, kita tidak menampilkannya di form ini. Anda bisa menambahkannya nanti. --}}

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Pengguna
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection