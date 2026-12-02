@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h2>Edit Peserta</h2>
        <p class="text-muted">Perbarui informasi peserta.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('participants.update', $participant) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini</label>
                    <div>
                        @if ($participant->photo)
                            <img
                                src="{{ asset('storage/' . $participant->photo) }}"
                                alt="Foto {{ $participant->name }}"
                                width="120"
                                height="120"
                                style="object-fit: cover; border-radius: 10px;"
                            >
                        @else
                            <p class="text-muted">Belum ada foto.</p>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label for="photo" class="form-label">Ganti Foto Peserta</label>
                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        class="form-control @error('photo') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp"
                    >
                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>
                    @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Peserta</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $participant->name) }}"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $participant->email) }}"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone', $participant->phone) }}"
                    >
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('participants.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
