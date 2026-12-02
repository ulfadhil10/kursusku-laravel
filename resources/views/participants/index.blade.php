@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Data Peserta</h2>
            <p class="text-muted mb-0">Kelola data peserta KursusKu.</p>
        </div>

        <a href="{{ route('participants.create') }}" class="btn btn-primary">
            + Tambah Peserta
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($participants as $participant)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if ($participant->photo)
                                        <img
                                            src="{{ asset('storage/' . $participant->photo) }}"
                                            alt="Foto {{ $participant->name }}"
                                            width="50"
                                            height="50"
                                            style="object-fit: cover; border-radius: 50%;"
                                        >
                                    @else
                                        <div style="
                                            width: 50px;
                                            height: 50px;
                                            border-radius: 50%;
                                            background-color: #EDE383;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            color: #351903;
                                        ">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="26"
                                                height="26"
                                                viewBox="0 0 24 24"
                                                fill="currentColor"
                                            >
                                                <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-4.42 0-8 2.24-8 5v3h16v-3c0-2.76-3.58-5-8-5Z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </td>

                                <td>{{ $participant->name }}</td>
                                <td>{{ $participant->email }}</td>
                                <td>{{ $participant->phone ?? '-' }}</td>

                                <td>
                                    <a
                                        href="{{ route('participants.edit', $participant) }}"
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    @if (auth()->user()->role === 'admin')
                                        <form
                                            action="{{ route('participants.destroy', $participant) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus peserta ini?')"
                                        >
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
                                <td colspan="6" class="text-center py-4">
                                    Belum ada data peserta.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
