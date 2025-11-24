<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    if (!empty($pesan)) {
        $query = "INSERT INTO saran (pesan) VALUES ('$pesan')";
        mysqli_query($conn, $query);
    }

    header("Location: index.php?status=success");
    exit;
}
?>
