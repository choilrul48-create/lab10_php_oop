<?php
require_once __DIR__ . '/class/form.php';
require_once __DIR__ . '/class/database.php';

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new Database();

        $nama          = $_POST['nama'] ?? '';
        $email         = $_POST['email'] ?? '';
        $pass          = password_hash($_POST['pass'] ?? '', PASSWORD_DEFAULT);
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
        $agama         = $_POST['agama'] ?? '';
        $hobi          = isset($_POST['hobi']) && is_array($_POST['hobi']) ? implode(', ', $_POST['hobi']) : '';
        $alamat        = $_POST['alamat'] ?? '';

        if ($db->insertMahasiswa($nama, $email, $pass, $jenis_kelamin, $agama, $hobi, $alamat)) {
            $pesan = "<p style='color: green; font-weight: bold;'>Data berhasil disimpan! <a href='index.php'>Lihat Data</a></p>";
        } else {
            $pesan = "<p style='color: red; font-weight: bold;'>Gagal menyimpan data.</p>";
        }
    } catch (Exception $e) {
        $pesan = "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
}

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
$form->addField("pass", "Password", "password");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
</head>

<body>
    <h2>Form Input Mahasiswa</h2>
    <?= $pesan; ?>
    <?php $form->displayForm(); ?>
    <br>
    <a href="index.php">&larr; Kembali ke Daftar Mahasiswa</a>
</body>

</html>