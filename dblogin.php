<?php
session_start();

// Database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coffeeshop";

ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$email = $_POST['email'];
$password = $_POST['password'];

// QUERY USER
$sql_users = "SELECT * FROM users WHERE email = ? AND password = ?";
$stmt_users = $conn->prepare($sql_users);
$stmt_users->bind_param("ss", $email, $password);
$stmt_users->execute();
$result_users = $stmt_users->get_result();

// QUERY STAFF
$sql_staff = "SELECT * FROM staff WHERE email = ? AND password = ?";
$stmt_staff = $conn->prepare($sql_staff);
$stmt_staff->bind_param("ss", $email, $password);
$stmt_staff->execute();
$result_staff = $stmt_staff->get_result();

try {

    // LOGIN USER BIASA
    if ($result_users->num_rows > 0) {

        $user = $result_users->fetch_assoc();

        $_SESSION['email'] = $user['email'];
        $_SESSION['userloggedin'] = true;

        echo '<script>alert("User login berhasil!"); window.location.href="menu.php";</script>';
        exit();
    }

    // LOGIN STAFF
    else if ($result_staff->num_rows > 0) {

        $staff = $result_staff->fetch_assoc();

        // ROLE YANG DIAKUI
        $allowedRoles = ['superadmin', 'admin', 'waiter', 'delivery boy'];

        if (in_array($staff['role'], $allowedRoles)) {

            $_SESSION['email'] = $staff['email'];
            $_SESSION['adminloggedin'] = true;
            $_SESSION['role'] = $staff['role'];

            echo '<script>alert("Staff login berhasil!"); window.location.href="Admin/index.php";</script>';
            exit();

        } else {
            header('Location: login.php?error=not_authorized');
            exit();
        }
    }

    // TIDAK ADA USER / STAFF
    else {
        header('Location: login.php?error=invalid_credentials');
        exit();
    }

} catch (Exception $e) {
    header('Location: login.php?error=server_error');
    exit();
}

$conn->close();
?>
