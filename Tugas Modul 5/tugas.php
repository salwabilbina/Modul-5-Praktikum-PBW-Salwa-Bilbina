<?php
// Inisialisasi variabel error dan data kosong
$error_msg = "";
$sukses_msg = "";
$nama = $email = $pesan = "";

// Memproses form hanya jika data dikirim melalui method POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi sederhana: memeriksa apakah ada kolom yang kosong
    if (empty($_POST["nama"]) || empty($_POST["email"]) || empty($_POST["pesan"])) {
        $error_msg = "Semua kolom input wajib diisi! Tidak boleh ada yang kosong.";
    } else {
        // Menerapkan htmlspecialchars() untuk membersihkan input data dari potensi serangan XSS
        $nama = htmlspecialchars(trim($_POST["nama"]));
        $email = htmlspecialchars(trim($_POST["email"]));
        $pesan = htmlspecialchars(trim($_POST["pesan"]));
        $sukses_msg = "Terima kasih! Pesan Anda telah berhasil dikirim.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital STITEK Bontang</title>
    <style>
        /* Desain dan Styling Menggunakan CSS Internal */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 40px 20px;
            color: #333;
        }
        .container {
            max-width: 600px;
            background: #ffffff;
            margin: 0 auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        header {
            text-align: center;
            border-bottom: 2px solid #eef2f3;
            margin-bottom: 25px;
            padding-bottom: 10px;
        }
        header h1 {
            font-size: 24px;
            color: #0056b3;
            margin: 0;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="email"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        textarea {
            resize: vertical;
            height: 100px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #0056b3;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background-color: #004085;
        }
        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .result-box {
            background-color: #f8f9fa;
            border-left: 4px solid #28a745;
            padding: 15px;
            margin-top: 25px;
            border-radius: 4px;
        }
        .result-box h3 {
            margin-top: 0;
            color: #155724;
        }
        .result-item {
            margin-bottom: 8px;
            font-size: 15px;
        }
        .result-item strong {
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Buku Tamu Digital STITEK Bontang</h1>
    </header>

    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <?php if (!empty($sukses_msg)): ?>
        <div class="alert alert-success"><?php echo $sukses_msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?php echo isset($_POST['nama']) && empty($sukses_msg) ? htmlspecialchars($_POST['nama']) : ''; ?>" placeholder="Masukkan nama lengkap Anda">
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) && empty($sukses_msg) ? htmlspecialchars($_POST['email']) : ''; ?>" placeholder="nama@example.com">
        </div>

        <div class="form-group">
            <label for="pesan">Pesan / Komentar</label>
            <textarea id="pesan" name="pesan" placeholder="Tuliskan pesan atau komentar Anda di sini..."><?php echo isset($_POST['pesan']) && empty($sukses_msg) ? htmlspecialchars($_POST['pesan']) : ''; ?></textarea>
        </div>

        <button type="submit">Kirim Pesan</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error_msg)): ?>
        <div class="result-box">
            <h3>Pesan Konfirmasi Data Diterima:</h3>
            <div class="result-item"><strong>Nama:</strong> <?php echo $nama; ?></div>
            <div class="result-item"><strong>Email:</strong> <?php echo $email; ?></div>
            <div class="result-item"><strong>Isi Pesan:</strong> <?php echo nl2br($pesan); ?></div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>