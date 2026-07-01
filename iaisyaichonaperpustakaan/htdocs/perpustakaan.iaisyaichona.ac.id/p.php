<?php
// AMANKAN SCRIPT INI DENGAN PASSWORD AGAR TIDAK DIRETAS ORANG LAIN
$password_rahasia = "TT"; 

if (!isset($_GET['pass']) || $_GET['pass'] !== $password_rahasia) {
    die("Akses ditolak. Gunakan ?pass=PASSWORD_ANDA di URL.");
}
?>
<!DOCTYPE html>
<html>
<head><title>Web Terminal Sementara</title></head>
<body>
    <form method="post">
        <input type="text" name="cmd" style="width:80%;" placeholder="Ketik perintah di sini (contoh: ls -la atau whoami)" autofocus>
        <input type="submit" value="Jalankan">
    </form>
    <hr>
    <pre>
    <?php
    if (isset($_POST['cmd'])) {
        $cmd = $_POST['cmd'];
        echo "<b>$clp-user@server:~$</b> " . htmlspecialchars($cmd) . "\n\n";
        // Jalankan perintah sistem dan tampilkan hasilnya
        echo shell_exec($cmd . " 2>&1");
    }
    ?>
    </pre>
</body>
</html>
