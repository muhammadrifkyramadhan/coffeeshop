<?php 
include 'db_connection.php'; // koneksi database

// ====================================
// PROSES KIRIM SARAN (INSERT)
// ====================================
if (isset($_POST['kirim'])) {
    $nama   = htmlspecialchars($_POST['nama']);
    $email  = htmlspecialchars($_POST['email']);
    $pesan  = htmlspecialchars($_POST['pesan']);

    $query = "INSERT INTO saran (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Terima kasih! Saran Anda sudah terkirim.'); window.location='Saran.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal mengirim saran!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kirim Saran & Kritik</title>
    <link rel="stylesheet" href="SarandanKritik.css">
</head>
<body>

<div class="form-container">
    <h2 class="form-title">Saran & Kritik</h2>

    <form method="POST" action="">
        <label>Nama</label>
        <input type="text" name="nama" required placeholder="Masukkan nama Anda">

        <label>Email</label>
        <input type="email" name="email" required placeholder="Masukkan email Anda">

        <label>Pesan</label>
        <textarea name="pesan" required placeholder="Tulis saran atau kritik..."></textarea>

        <button type="submit" name="kirim" class="btn-kirim">Kirim</button>
    </form>
</div>

</body>
</html>
