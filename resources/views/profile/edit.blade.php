@extends('layouts.app')

@section('title', 'Edit Profil - KursusKu')

@section('content')
<section class="section">
    <div class="form-card">
        <div class="page-intro" style="margin-top: 0;">
            <span class="eyebrow">Pengaturan Akun</span>
            <h1>Edit Profil</h1>
            <p>Perbarui informasi akun kamu.</p>
        </div>

        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name"
                    value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                    value="{{ old('username', $user->username) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label for="profile_photo">Foto Profil</label>
                <input type="file" id="profile_photo" name="profile_photo"
                    accept="image/jpeg,image/png,image/webp">
                <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('profile.index') }}" class="btn-primary"
                    style="background-color: #925E06; text-decoration: none;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</section>
@endsection
