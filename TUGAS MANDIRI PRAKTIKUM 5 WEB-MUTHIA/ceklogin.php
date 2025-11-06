<?php
session_start();


$users = [
  "Admin" => "pass@admiN1",
  "Anita" => "pass@anitA2",
  "Sapta" => "pass@saptA3",
  "muthia"   => "nur" 
];

$username = $_POST['username'];
$password = $_POST['password'];


if (isset($users[$username])) {
    if ($users[$username] == $password) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Password yang dimasukkan salah'); window.location='login.php';</script>";
    }
} else {
    echo "<script>alert('Username tidak terdaftar'); window.location='login.php';</script>";
}
?>
