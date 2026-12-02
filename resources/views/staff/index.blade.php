@extends('layouts.app')

@section('title', 'Manajemen Akun Staf - KursusKu')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Manajemen Akun Staf</h2>
            <p>Kelola akun Admin dan Operator KursusKu.</p>
        </div>

        <a href="{{ route('staff.create') }}" class="btn btn-success">
            + Tambah Staf
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($staffs as $staff)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $staff->name }}</td>
                        <td>{{ $staff->username }}</td>
                        <td>{{ $staff->email }}</td>
                        <td>
                            <span class="badge {{ $staff->role === 'admin' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($staff->role) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('staff.edit', $staff->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            @if ($staff->id !== \Illuminate\Support\Facades\Auth::id())
                                <form action="{{ route('staff.destroy', $staff->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus akun staf ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada akun staf.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
