<?php
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

session_start();

// Sudah login: langsung ke katalog
if (isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

$pesan = "";
$user = "";

if (isset($_POST["masuk"])) {
    $user = trim($_POST["user"] ?? "");
    $sandi = $_POST["sandi"] ?? "";

    if ($user === "" || $sandi === "") {
        $pesan = "Nama pengguna dan kata sandi wajib diisi.";
    } else {
        try {
            $stmt = mysqli_prepare(
                $koneksi,
                "SELECT id, nama, sandi FROM pengguna WHERE username = ?"
            );
            mysqli_stmt_bind_param($stmt, "s", $user);
            mysqli_stmt_execute($stmt);

            $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if ($baris && password_verify($sandi, $baris["sandi"])) {
                session_regenerate_id(true);

                $_SESSION["id"] = $baris["id"];
                $_SESSION["nama"] = $baris["nama"];

                header("Location: index.php");
                exit;
            }

            $pesan = "Nama pengguna atau kata sandi salah.";
        } catch (mysqli_sql_exception $e) {
            error_log("Login gagal: " . $e->getMessage());
            $pesan = "Layanan sedang bermasalah. Coba lagi beberapa saat.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk &middot; <?= NAMA_APLIKASI ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="latar-masuk">
    <main class="kartu-masuk">
        <h1>Masuk ke <?= NAMA_APLIKASI ?></h1>
        <p class="ringkas">Gunakan akun terdaftar untuk mengelola katalog.</p>

        <?php if ($pesan !== ""): ?>
            <p class="pesan-error"><?= htmlspecialchars($pesan) ?></p>
        <?php endif; ?>

        <form method="post" action="login.php" class="form-vertikal">
            <p>
                <label for="user">Nama pengguna</label>
                <input type="text" id="user" name="user"
                       value="<?= htmlspecialchars($user) ?>"
                       autocomplete="username" required>
            </p>
            <p>
                <label for="sandi">Kata sandi</label>
                <input type="password" id="sandi" name="sandi"
                       autocomplete="current-password" required>
            </p>
            <button type="submit" name="masuk">Masuk</button>
        </form>
    </main>
</body>
</html>
