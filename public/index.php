<?php
require "koneksi.php";

$pribadi    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tbl_data_pribadi LIMIT 1"));
$kebiasaan  = mysqli_query($koneksi, "SELECT * FROM tbl_kebiasaan");
$gallery    = mysqli_query($koneksi, "SELECT * FROM tbl_gallery");
$pendidikan = mysqli_query($koneksi, "SELECT * FROM tbl_pendidikan");
$skill      = mysqli_query($koneksi, "SELECT * FROM tbl_skill");
$proyek     = mysqli_query($koneksi, "SELECT * FROM tbl_portofolio");
$status     = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portofolio | <?= e($pribadi["nama"]) ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <header>
    <nav>
      <a href="#beranda">Beranda</a>
      <a href="#Tentang">Tentang saya</a>
      <a href="#proyek">Proyek</a>
      <a href="#kontak">Kontak</a>
    </nav>
  </header>

  <main>

    <section id="beranda">
      <div class="banner"></div>
      <img class="foto" src="<?= e($pribadi["foto"]) ?>" alt="Foto <?= e($pribadi["nama"]) ?>">

      <h1><?= e($pribadi["nama"]) ?></h1>
      <p><?= e($pribadi["jurusan"]) ?>, <?= e($pribadi["kampus"]) ?></p>
      <p style="font-size: 14px;">Angkatan <?= e($pribadi["angkatan"]) ?></p>

      <h2>Tentang Saya</h2>
      <p><?= e($pribadi["sapaan"]) ?></p>
      <p><a href="#Tentang">Baca selengkapnya</a></p>
    </section>

    <section id="Tentang">
      <h1>Tentang Saya</h1>

      <div class="intro">
        <p><?= e($pribadi["tentang1"]) ?></p>
        <p><?= e($pribadi["tentang2"]) ?></p>
      </div>

      <h1>Kebiasaan</h1>
      <ul>
        <?php while ($k = mysqli_fetch_assoc($kebiasaan)) { ?>
          <li><?= e($k["nama_kebiasaan"]) ?></li>
        <?php } ?>
      </ul>

      <h1>Data Diri</h1>
      <table>
        <tr><th>Nama</th><td><?= e($pribadi["nama"]) ?></td></tr>
        <tr><th>Umur</th><td><?= e($pribadi["umur"]) ?></td></tr>
        <tr><th>Gender</th><td><?= e($pribadi["gender"]) ?></td></tr>
        <tr><th>Asal</th><td><?= e($pribadi["asal"]) ?></td></tr>
      </table>

      <h1>Pendidikan</h1>
      <table>
        <tr><th>Institusi</th><th>Jurusan</th><th>Tahun</th></tr>
        <?php while ($p = mysqli_fetch_assoc($pendidikan)) { ?>
          <tr>
            <td><?= e($p["institusi"]) ?></td>
            <td><?= e($p["jurusan"]) ?></td>
            <td><?= e($p["tahun"]) ?></td>
          </tr>
        <?php } ?>
      </table>

      <h1>Skill</h1>
      <table>
        <tr><th>Skill</th><th>Level</th></tr>
        <?php while ($s = mysqli_fetch_assoc($skill)) { ?>
          <tr>
            <td><?= e($s["nama_skill"]) ?></td>
            <td><?= e($s["level"]) ?></td>
          </tr>
        <?php } ?>
      </table>

      <h1>Gallery</h1>
      <div>
        <?php while ($g = mysqli_fetch_assoc($gallery)) { ?>
          <img class="gambar" src="<?= e($g["file_gambar"]) ?>" alt="<?= e($g["keterangan"]) ?>">
        <?php } ?>
      </div>
    </section>

    <section id="proyek">
      <h1>Proyek</h1>
      <div class="container">
        <div class="row g-3">
          <?php while ($x = mysqli_fetch_assoc($proyek)) { ?>
            <div class="col-12 col-md-4">
              <article class="card h-100">
                <div class="card-body">
                  <h2 class="h5 card-title"><?= e($x["judul"]) ?></h2>
                  <p class="card-text"><?= e($x["deskripsi"]) ?></p>
                  <span class="badge bg-secondary"><?= e($x["teknologi"]) ?></span>
                </div>
              </article>
            </div>
          <?php } ?>
        </div>
      </div>
    </section>

    <section id="kontak">
      <h1>Kontak</h1>

      <?php if ($status === "sukses") { ?>
        <p style="color: green;">Pesan berhasil dikirim. Terima kasih!</p>
      <?php } elseif ($status === "gagal") { ?>
        <p style="color: red;">Pesan gagal dikirim. Periksa lagi isian Anda.</p>
      <?php } ?>

      <form action="kirim_kontak.php" method="post">
        <input type="text" name="nama" placeholder="Nama" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="text" name="pesan" placeholder="Pesan" required><br>
        <button type="submit">Kirim</button>
      </form>
    </section>

  </main>

  <footer>
    <p>&copy; <?= date("Y") ?> <?= e($pribadi["nama"]) ?>. <?= e($pribadi["kampus"]) ?>.</p>
  </footer>
</body>

</html>
