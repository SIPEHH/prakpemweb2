<?php
session_start();
$_SESSION['username'] = $username;

if (empty($_SESSION['username'])) {
    header("location:login.php?pesan=belum_login");
}
