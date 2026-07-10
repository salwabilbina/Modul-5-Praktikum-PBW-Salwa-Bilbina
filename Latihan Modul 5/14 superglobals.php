<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Presensi Laboratorium Komputer</title>
</head>
<body>

    <form method="post" action="">
        <label for="pc">Nomor PC Laboratorium Anda:</label>
        <input type="text" id="pc" name="nomor_pc" placeholder="Contoh: PC-07">
        <input type="submit" value="Konfirmasi Kehadiran">
    </form>
    <br>

    <?php
    if (isset($_POST['nomor_pc']) && !empty($_POST['nomor_pc'])) {
        $pc = htmlspecialchars($_POST['nomor_pc']);
        echo "Status Akses: Anda sukses melakukan login pada workstation <strong>" . $pc . "</strong>.";
    }
    ?>

</body>
</html>