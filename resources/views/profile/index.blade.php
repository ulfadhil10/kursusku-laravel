
@extends('layouts.app')

@section('title', 'Profil Saya - KursusKu')

@section('content')
<style>
    .profile-page {
        width: min(1100px, 94%);
        margin: 45px auto;
        color: #351903;
    }

    .profile-banner {
        background: linear-gradient(115deg, #365004, #66851c, #8DA432);
        padding: 35px 40px 85px;
        border-radius: 18px 18px 0 0;
        color: #FFFBEA;
    }

    .profile-banner h2 {
        font-size: 27px;
        margin: 0 0 8px;
    }

    .profile-banner p {
        margin: 0;
        opacity: .9;
        font-size: 15px;
    }

    .profile-main {
        background: #fff;
        padding: 0 40px 35px;
        border-radius: 0 0 18px 18px;
        box-shadow: 0 8px 30px rgba(53,25,3,.10);
    }

    .profile-identity {
        display: flex;
        align-items: center;
        gap: 22px;
        margin-top: -55px;
        position: relative;
        padding-bottom: 28px;
        border-bottom: 1px solid #eee;
    }

    .profile-photo-wrapper {
        position: relative;
        width: 115px;
        height: 115px;
        min-width: 115px;
    }

    .profile-photo {
        width: 115px;
        height: 115px;
        min-width: 115px;
        border: 6px solid white;
        border-radius: 50%;
        background: #EDE383;
        color: #365004;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 43px;
        font-weight: bold;
        box-shadow: 0 3px 12px rgba(0,0,0,.12);
        object-fit: cover;
    }

    .profile-photo-edit {
        position: absolute;
        right: 2px;
        bottom: 2px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #365004;
        color: white;
        border: 3px solid white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 17px;
        transition: .2s;
    }

    .profile-photo-edit:hover {
        background: #8DA432;
    }

    .profile-identity h1 {
        font-size: 25px;
        margin: 23px 0 5px;
    }

    .profile-identity p {
        color: #777;
        margin: 0;
        font-size: 14px;
    }

    .profile-badge {
        display: inline-block;
        margin-top: 10px;
        background: #edf4dc;
        color: #365004;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .profile-layout {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 25px;
        margin-top: 30px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e9ecd9;
        border-radius: 13px;
        padding: 25px;
    }

    .profile-card h3 {
        font-size: 18px;
        margin: 0 0 7px;
        color: #365004;
    }

    .profile-card .description {
        color: #888;
        font-size: 13px;
        margin: 0 0 23px;
        line-height: 1.6;
    }

    .profile-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 7px;
    }

    .profile-card-header h3 {
        margin: 0;
    }

    .edit-info-link {
        color: #66851c;
        font-size: 12px;
        font-weight: bold;
        text-decoration: none;
    }

    .edit-info-link:hover {
        color: #351903;
        text-decoration: underline;
    }

    .profile-info {
        padding: 15px 16px;
        background: #fafbf6;
        border: 1px solid #edf0e4;
        border-radius: 9px;
        margin-bottom: 13px;
    }

    .profile-info:last-child {
        margin-bottom: 0;
    }

    .profile-info label {
        display: block;
        color: #888;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .profile-info p {
        font-size: 15px;
        font-weight: 600;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .account-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 0;
        border-bottom: 1px solid #eee;
    }

    .account-item:last-child {
        border-bottom: none;
    }

    .account-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        border-radius: 10px;
        background: #f1f4e5;
        color: #365004;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .account-item small {
        display: block;
        color: #888;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .account-item strong {
        font-size: 14px;
    }

   .profile-alert {
    background: #edf4dc;
    color: #365004;
    padding: 13px 18px;
    border-radius: 8px;
    margin: 20px 0 25px;
    position: relative;
    z-index: 1;
}
    .profile-error {
        background: #fff0ed;
        color: #a12616;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    @media(max-width: 750px) {
        .profile-page {
            margin: 25px auto;
        }

        .profile-banner {
            padding: 28px 22px 75px;
        }

        .profile-main {
            padding: 0 20px 25px;
        }

        .profile-layout {
            grid-template-columns: 1fr;
        }

        .profile-identity {
            gap: 13px;
            padding-top: 10px;  
        }

        .profile-photo-wrapper,
        .profile-photo {
            width: 85px;
            height: 85px;
            min-width: 85px;
        }

        .profile-photo {
            font-size: 30px;
        }

        .profile-photo-edit {
            width: 31px;
            height: 31px;
            font-size: 14px;
        }

        .profile-identity h1 {
            font-size: 19px;
        }
    }
</style>

<section class="profile-page">

    <div class="profile-banner">
        <h2>Profil Pengguna</h2>
        <p>Selamat datang di halaman akun KursusKu.</p>
    </div>

    <div class="profile-main">

        @if (session('success'))
            <div class="profile-alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="profile-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="profile-identity">

            <form action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="photoForm">

                @csrf
                @method('PUT')

                <input type="hidden" name="name" value="{{ $user->name }}">
                <input type="hidden" name="username" value="{{ $user->username }}">
                <input type="hidden" name="email" value="{{ $user->email }}">

                <div class="profile-photo-wrapper">

                    @if ($user->profile_photo)
                        <img
                            src="{{ asset('storage/' . $user->profile_photo) }}"
                            alt="Foto Profil"
                            class="profile-photo">
                    @else
                        <div class="profile-photo">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                    <label for="profile_photo"
                           class="profile-photo-edit"
                           title="Ganti foto profil">
                        ✎
                    </label>

                    <input
                        type="file"
                        id="profile_photo"
                        name="profile_photo"
                        accept="image/jpeg,image/png,image/webp"
                        hidden
                        onchange="document.getElementById('photoForm').submit()">
                </div>
            </form>

            <div>
                <h1>{{ $user->name }}</h1>
                <p>{{ $user->email }}</p>
                <span class="profile-badge">● Akun Aktif</span>
            </div>
        </div>

        <div class="profile-layout">

            <div class="profile-card">
                <div class="profile-card-header">
                    <h3>Informasi Pribadi</h3>

                    <a href="{{ route('profile.edit') }}"
                       class="edit-info-link">
                        ✎ Edit Informasi Akun
                    </a>
                </div>

                <p class="description">
                    Informasi identitas pengguna yang terdaftar pada KursusKu.
                </p>

                <div class="profile-info">
                    <label>Nama Lengkap</label>
                    <p>{{ $user->name }}</p>
                </div>

                <div class="profile-info">
                    <label>Username</label>
                    <p>{{ $user->username }}</p>
                </div>

                <div class="profile-info">
                    <label>Alamat Email</label>
                    <p>{{ $user->email }}</p>
                </div>

                <div class="profile-info">
                    <label>ID Pengguna</label>
                    <p>#{{ $user->id }}</p>
                </div>
            </div>

            <div class="profile-card">
                <h3>Ringkasan Akun</h3>
                <p class="description">
                    Informasi umum mengenai akun Anda.
                </p>

                <div class="account-item">
                    <div class="account-icon">◷</div>
                    <div>
                        <small>Tanggal Bergabung</small>
                        <strong>{{ $user->created_at->format('d F Y') }}</strong>
                    </div>
                </div>

                <div class="account-item">
                    <div class="account-icon">✓</div>
                    <div>
                        <small>Status Akun</small>
                        <strong>Aktif</strong>
                    </div>
                </div>

                <div class="account-item">
                    <div class="account-icon">⌂</div>
                    <div>
                        <small>Platform</small>
                        <strong>KursusKu</strong>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
@endsection
