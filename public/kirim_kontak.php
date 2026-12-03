<?php
require "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: index.php");
  exit;
}

$nama  = trim($_POST["nama"] ?? "");
$email = trim($_POST["email"] ?? "");
$pesan = trim($_POST["pesan"] ?? "");

if ($nama === "" || $pesan === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  header("Location: index.php?status=gagal#kontak");
  exit;
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_kontak (nama, email, pesan) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $pesan);
$ok = mysqli_stmt_execute($stmt);

header("Location: index.php?status=" . ($ok ? "sukses" : "gagal") . "#kontak");
exit;
