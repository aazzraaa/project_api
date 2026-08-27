<?php

include "koneksi.php";
include "functions/fonnte.php";


$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$password = $_POST['password'] ?? '';


if ($nama == '' || $email == '' || $no_hp == '' || $password == '') {

    die("Semua data wajib diisi.");

}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die("Format email tidak valid.");

}


$nomor = formatNomor($no_hp);

if (strlen($nomor) < 10) {

    die("Nomor WhatsApp tidak valid.");

}


$cek = mysqli_prepare(
    $conn,
    "SELECT id FROM users WHERE email = ? OR no_hp = ?"
);

mysqli_stmt_bind_param(
    $cek,
    "ss",
    $email,
    $no_hp
);

mysqli_stmt_execute($cek);

$hasil = mysqli_stmt_get_result($cek);


if (mysqli_num_rows($hasil) > 0) {

    die("Email atau nomor WhatsApp sudah terdaftar.");

}


$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);


$sql = mysqli_prepare(
    $conn,
    "INSERT INTO users (nama, email, no_hp, password)
     VALUES (?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $sql,
    "ssss",
    $nama,
    $email,
    $no_hp,
    $password_hash
);


if (mysqli_stmt_execute($sql)) {

    // ==================================
    // DATABASE BERHASIL
    // SEKARANG BARU KIRIM WHATSAPP
    // ==================================

    $pesan = "🎉 REGISTRASI BERHASIL

Halo, $nama! 👋

Selamat, akun Anda telah berhasil dibuat.

📧 Email:
$email

📱 WhatsApp:
$no_hp

Terima kasih telah melakukan registrasi.";


    $wa = kirimWhatsApp($no_hp, $pesan);

echo "<pre>";
print_r($wa);
echo "</pre>";


    echo "<h2>Registrasi berhasil!</h2>";


    if ($wa['success']) {

        echo "<p>Notifikasi WhatsApp berhasil diproses.</p>";

    } else {

        echo "<p>Registrasi berhasil, tetapi notifikasi WhatsApp gagal dikirim.</p>";

    }

} else {

    echo "<p>Registrasi gagal disimpan ke database.</p>";

}