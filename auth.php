<?php
// auth.php - satu penjaga untuk semua halaman yang butuh login
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}
