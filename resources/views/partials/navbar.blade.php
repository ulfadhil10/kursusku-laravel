<style>
    .navbar-custom {
        background-color: #351903;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        padding: 15px 25px;
        gap: 12px;
    }

    .navbar-custom a,
    .navbar-custom .user-menu summary {
        color: #EDE383;
        text-decoration: none;
        font-weight: bold;
        font-size: 14px;
        padding: 10px 18px;
        border-radius: 7px;
        background-color: #365004;
        transition: all 0.2s ease;
        cursor: pointer;
        list-style: none;
        display: inline-block;
    }

    .navbar-custom a:hover,
    .navbar-custom .user-menu summary:hover {
        background-color: #8DA432;
        color: #fff;
        transform: translateY(-2px);
    }

    .navbar-custom a.active {
        background-color: #8DA432;
        color: #fff;
    }

    .user-menu {
        position: relative;
    }

    .user-menu summary::-webkit-details-marker {
        display: none;
    }

    .user-menu summary::after {
        content: " ▾";
        font-size: 12px;
    }

    .user-dropdown {
        position: absolute;
        top: calc(100% + 10px);
        left: 0;
        min-width: 190px;
        background: #FFFBEA;
        border: 1px solid #EDE383;
        border-radius: 9px;
        padding: 8px;
        box-shadow: 0 8px 20px rgba(0,0,0,.18);
        z-index: 1000;
    }

    .user-dropdown a {
        display: block;
        background: transparent;
        color: #351903;
        padding: 11px 13px;
        border-radius: 6px;
        font-size: 13px;
    }

    .user-dropdown a:hover {
        background: #EDE383;
        color: #351903;
        transform: none;
    }

    .user-dropdown form {
        margin: 0;
    }

    .user-dropdown button {
        width: 100%;
        text-align: left;
        background: transparent;
        border: none;
        color: #9b2929;
        padding: 11px 13px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
    }

    .user-dropdown button:hover {
        background: #f5e2d9;
    }

    @media (max-width: 600px) {
        .navbar-custom {
            gap: 8px;
            padding: 12px;
        }

        .navbar-custom a,
        .navbar-custom .user-menu summary {
            font-size: 12px;
            padding: 9px 12px;
        }
    }
</style>

<header style="background-color: #365004; color: #EDE383; text-align: center; padding: 25px 0;">
    <div class="container">
        <h1 style="margin: 0; font-size: 32px; font-weight: bold; color: #EDE383;">
            KursusKu
        </h1>
        <p style="margin: 5px 0 0 0; font-size: 14px; color: #EDE383;">
            Belajar Teknologi, Bangun Masa Depan
        </p>
    </div>
</header>

<nav class="navbar-custom">

    @auth
        <details class="user-menu">
            <summary>{{ Auth::user()->name }}</summary>

            <div class="user-dropdown">
                <a href="{{ route('profile.index') }}">Profil Saya</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </details>

        <a href="{{ route('dashboard.index') }}">Dashboard</a>
        <a href="{{ route('courses.index') }}">Data Kursus</a>
        <a href="{{ route('participants.index') }}">Data Peserta</a>
        <a href="{{ route('enrollments.index') }}">Data Pendaftaran</a>

        @if (Auth::user()->role === 'admin')
            <a href="{{ route('staff.index') }}">Kelola Staf</a>
        @endif

    @else
        <a href="{{ route('login') }}">Login</a>
    @endauth

    <a href="{{ route('home') }}">Beranda</a>
    <a href="{{ route('home') }}#keunggulan">Keunggulan</a>
    <a href="{{ route('courses.index') }}">Katalog</a>
    <a href="{{ route('home') }}#alur">Cara Daftar</a>
    <a href="{{ route('home') }}#media">Media</a>
    <a href="{{ route('home') }}#kontak">Kontak</a>
    <a href="{{ route('public-registration.create') }}">Pendaftaran Peserta</a>

</nav>
