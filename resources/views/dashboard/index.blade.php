@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
<div class="dashboard-wrapper">

    <aside class="dashboard-sidebar">
        <div class="dashboard-brand">
            <div class="brand-icon">K</div>
            <div>
                <h4>KursusKu</h4>
                <small>Learning Management</small>
            </div>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <a href="{{ route('dashboard.index') }}" class="sidebar-link active">
            <span>▦</span> Dashboard
        </a>

        <a href="{{ route('courses.index') }}" class="sidebar-link">
            <span>▤</span> Data Course
        </a>

        <a href="{{ route('participants.index') }}" class="sidebar-link">
            <span>♙</span> Data Peserta
        </a>

        <a href="{{ route('enrollments.index') }}" class="sidebar-link">
            <span>▧</span> Pendaftaran
        </a>

        @if ($user->role === 'admin')
            <div class="sidebar-label">ADMINISTRASI</div>
            <a href="#" class="sidebar-link">
                <span>⚙</span> Manajemen Akun Staf
            </a>
        @endif

        <div class="sidebar-bottom">
            <div class="sidebar-user">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <strong>{{ $user->name }}</strong>
                    <small>{{ ucfirst($user->role) }}</small>
                </div>
            </div>

            <a href="{{ route('profile.index') }}" class="sidebar-link">
                <span>◉</span> Profil Saya
            </a>
        </div>
    </aside>

    <section class="dashboard-main">

        <header class="dashboard-topbar">
            <div>
                <span class="dashboard-eyebrow">OVERVIEW</span>
                <h2>Dashboard</h2>
            </div>

            <div class="dashboard-role">
                <span class="role-dot"></span>
                {{ ucfirst($user->role) }} Account
            </div>
        </header>

        <div class="dashboard-welcome">
            <div>
                <span class="welcome-tag">KURSUSKU MANAGEMENT</span>
                <h1>Selamat datang, {{ $user->name }}!</h1>
                <p>
                    Kelola kegiatan kursus dan data peserta melalui dashboard ini.
                </p>
            </div>
            <div class="welcome-decoration">K</div>
        </div>

        <div class="dashboard-section-heading">
            <div>
                <h3>Ringkasan Data</h3>
                <p>Informasi keseluruhan sistem KursusKu.</p>
            </div>
        </div>

        <div class="dashboard-stats">

            <div class="stat-card">
                <div class="stat-icon course-icon">▤</div>
                <span>Total Course</span>
                <h2>{{ $data['totalCourses'] }}</h2>
                <a href="{{ route('courses.index') }}">Lihat data →</a>
            </div>

            <div class="stat-card">
                <div class="stat-icon participant-icon">♙</div>
                <span>Total Peserta</span>
                <h2>{{ $data['totalParticipants'] }}</h2>
                <a href="{{ route('participants.index') }}">Lihat data →</a>
            </div>

            <div class="stat-card">
                <div class="stat-icon enrollment-icon">▧</div>
                <span>Total Pendaftaran</span>
                <h2>{{ $data['totalEnrollments'] }}</h2>
                <a href="{{ route('enrollments.index') }}">Lihat data →</a>
            </div>

            @if ($user->role === 'admin')
                <div class="stat-card">
                    <div class="stat-icon staff-icon">♧</div>
                    <span>Total Akun Staf</span>
                    <h2>{{ $data['totalStaff'] }}</h2>
                    <a href="#">Kelola akun →</a>
                </div>
            @endif

        </div>

        <div class="dashboard-section-heading menu-heading">
            <div>
                <h3>Menu Pengelolaan</h3>
                <p>Pilih menu untuk mengelola data sistem.</p>
            </div>
        </div>

        <div class="dashboard-menu-grid">

            <a href="{{ route('courses.index') }}" class="dashboard-menu-card">
                <div class="menu-card-icon">▤</div>
                <div>
                    <h4>Data Course</h4>
                    <p>Kelola informasi dan program kursus.</p>
                </div>
                <span class="menu-arrow">→</span>
            </a>

            <a href="{{ route('participants.index') }}" class="dashboard-menu-card">
                <div class="menu-card-icon">♙</div>
                <div>
                    <h4>Data Peserta</h4>
                    <p>Lihat dan kelola informasi peserta.</p>
                </div>
                <span class="menu-arrow">→</span>
            </a>

            <a href="{{ route('enrollments.index') }}" class="dashboard-menu-card">
                <div class="menu-card-icon">▧</div>
                <div>
                    <h4>Pendaftaran</h4>
                    <p>Kelola data pendaftaran kursus.</p>
                </div>
                <span class="menu-arrow">→</span>
            </a>

            @if ($user->role === 'admin')
                <a href="#" class="dashboard-menu-card">
                    <div class="menu-card-icon">⚙</div>
                    <div>
                        <h4>Manajemen Akun Staf</h4>
                        <p>Kelola akun Admin dan Operator.</p>
                    </div>
                    <span class="menu-arrow">→</span>
                </a>
            @endif

        </div>

        <div class="dashboard-notice">
            <strong>Hak Akses {{ ucfirst($user->role) }}</strong>

            @if ($user->role === 'admin')
                <p>Anda memiliki akses untuk melihat, menambah, mengedit, dan menghapus data serta mengelola akun staf.</p>
            @else
                <p>Anda dapat melihat, menambah, dan mengedit data course serta peserta. Penghapusan data dan manajemen akun staf hanya dapat dilakukan Admin.</p>
            @endif
        </div>

        <footer class="dashboard-footer">
            © {{ date('Y') }} KursusKu. All rights reserved.
        </footer>

    </section>
</div>
@endsection
