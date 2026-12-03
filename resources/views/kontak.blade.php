@extends('layouts.main')

@section('title', 'Kontak')

@section('content')
<section id="kontak" class="section section-alt">
    <div class="container kontak-wrap">
        <h1 class="h2">Kontak</h1>
        <p>Ada pertanyaan atau ajakan kerja sama? Tulis pesan di bawah.</p>

        @if (session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/kontak" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label for="pesan" class="form-label">Pesan</label>
                <textarea class="form-control" id="pesan" name="pesan" rows="4" required>{{ old('pesan') }}</textarea>
            </div>
            <button type="submit" class="btn btn-main">Kirim pesan</button>
        </form>
    </div>
</section>
@endsection