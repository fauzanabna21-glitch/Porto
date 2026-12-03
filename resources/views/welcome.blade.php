<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portofolio | Fauzan Abna Ghazi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<header>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#beranda">Fzan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="#proyek">Proyek</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main style="padding-top: 70px;">

    <section id="beranda" class="container py-5 text-center">
        <img src="{{ asset('Foto Profile.jpg') }}" alt="Foto profil"
             class="rounded-circle mb-3" width="180" height="180" style="object-fit: cover;">
        <h1>Fauzan Abna Ghazi</h1>
        <p class="lead">Mahasiswa Teknik Informatika, Universitas Paramadina</p>
        <a href="#proyek" class="btn btn-dark">Lihat Proyek</a>
    </section>

    <section id="tentang" class="bg-light py-5">
        <div class="container">
            <h2 class="mb-3">Tentang Saya</h2>
            <p>
                Saya Fauzan, mahasiswa Teknik Informatika angkatan 2025 di Universitas Paramadina,
                berasal dari Palembang. Saya sedang belajar membangun aplikasi dan website.
            </p>
        </div>
    </section>

    <section id="proyek" class="container py-5">
        <h2 class="mb-4">Proyek</h2>
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <div class="card h-100">
                    <img src="{{ asset('Random foto 1.jpg') }}" class="card-img-top" alt="Penyuluh-AI">
                    <div class="card-body">
                        <h5 class="card-title">Penyuluh-AI</h5>
                        <p class="card-text">Aplikasi desktop diagnosis penyakit tanaman dari foto.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card h-100">
                    <img src="{{ asset('Random foto 2.jpg') }}" class="card-img-top" alt="Portofolio Pribadi">
                    <div class="card-body">
                        <h5 class="card-title">Portofolio Pribadi</h5>
                        <p class="card-text">Website portofolio ini, dibuat dengan Laravel dan Bootstrap.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card h-100">
                    <img src="{{ asset('Random foto 3.jpg') }}" class="card-img-top" alt="Sewa Lapangan">
                    <div class="card-body">
                        <h5 class="card-title">Sewa Lapangan</h5>
                        <p class="card-text">Website sewa lapangan dengan database MySQL.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak" class="bg-light py-5">
        <div class="container" style="max-width: 600px;">
            <h2 class="mb-3">Kontak</h2>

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
                <button type="submit" class="btn btn-dark">Kirim</button>
            </form>
        </div>
    </section>

</main>

<footer class="bg-dark text-white text-center py-3">
    &copy; {{ date('Y') }} Fauzan Abna Ghazi
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>