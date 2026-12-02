@extends('layouts.app')

@section('title', 'Sign Up - KursusKu')

@section('content')
<section class="section">
    <div class="form-card" style="max-width: 550px; margin: 40px auto;">

        <div class="page-intro" style="margin-top: 0;">
            <span class="eyebrow">Buat Akun Baru</span>
            <h1>Daftar KursusKu</h1>
            <p>Buat akun untuk mulai mengikuti berbagai program kursus.</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap" required>
                @error('name')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                    value="{{ old('username') }}"
                    placeholder="Buat username" required>
                @error('username')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email" required>
                @error('email')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label for="password">Password</label>

                <div style="position: relative;">
                    <input type="password" id="password" name="password"
                        placeholder="Minimal 8 karakter" required
                        style="width: 100%; box-sizing: border-box; padding: 14px 45px 14px 15px; border: 1px solid #c9c98c; border-radius: 12px; background: #fffdf2; font: inherit;">

                    <button type="button" class="toggle-password"
                        data-target="password"
                        aria-label="Lihat password"
                        style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer; color: #365004; font-size: 17px;">
                        👁
                    </button>
                </div>

                @error('password')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <!-- KONFIRMASI PASSWORD -->
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>

                <div style="position: relative;">
                    <input type="password" id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password" required
                        style="width: 100%; box-sizing: border-box; padding: 14px 45px 14px 15px; border: 1px solid #c9c98c; border-radius: 12px; background: #fffdf2; font: inherit;">

                    <button type="button" class="toggle-password"
                        data-target="password_confirmation"
                        aria-label="Lihat konfirmasi password"
                        style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer; color: #365004; font-size: 17px;">
                        👁
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary"
                style="width: 100%; margin-top: 10px;">
                Daftar Sekarang
            </button>
        </form>

        <p style="text-align: center; margin-top: 20px;">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color: #365004;">
                Login di sini
            </a>
        </p>

    </div>
</section>

<script>
document.querySelectorAll('.toggle-password').forEach(button => {
    button.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);

        if (input.type === 'password') {
            input.type = 'text';
            this.textContent = '🙈';
        } else {
            input.type = 'password';
            this.textContent = '👁';
        }
    });
});
</script>
@endsection
