<?php
include 'koneksi.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tgl_waktu = $_POST['tanggal_waktu'];
    $kategori  = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $status    = "Menunggu"; 

    $query = "INSERT INTO laporan_keluhan (tanggal_waktu, kategori, deskripsi, status) 
              VALUES ('$tgl_waktu', '$kategori', '$deskripsi', '$status')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Laporan Anda berhasil dikirim!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BaktiBanua - Pelaporan Keluhan Masyarakat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="container">
            <h1>BaktiBanua</h1>
            <p>Sistem Pelaporan & Analitik Perhubungan Banjarmasin</p>
        </div>
    </header>

    <nav>
        <a href="index.php">Beranda</a>
        <a href="#lapor">Tambah Keluhan</a>
        <a href="#kepadatan">Cek Kepadatan</a> <a href="login.php" style="color: #ff4d4d; font-weight: bold;">Logout</a> </nav>

<main class="container">
    <section id="lapor" class="card">
        <h3><center>Formulir Pengaduan BaktiBanua</center></h3>
        <p style="text-align: center; font-size: 0.9em;">Laporan akan diklasifikasi otomatis oleh Machine Learning</p>
        <hr>

        <form method="POST" action="index.php">
            <label>Tanggal & Waktu Kejadian:</label>
            <input type="datetime-local" name="tanggal_waktu" required>

            <label>Kategori Keluhan (Fasilitas & Kenyamanan):</label>
            <select name="kategori" required>
                <option value="" disabled selected>Pilih kategori keluhan...</option>
                <option value="Kebersihan">Kebersihan Kursi & Lantai Bus</option>
                <option value="AC">Suhu AC Kurang Dingin / Mati</option>
                <option value="Perilaku">Perilaku Petugas/Sopir Bus</option>
                <option value="Fasilitas">Fasilitas Pegangan & Jendela Rusak</option>
                <option value="Keamanan">Kenyamanan & Keamanan Penumpang</option>
            </select>
            
            <label>Deskripsi Keluhan:</label>
            <textarea name="deskripsi" placeholder="Contoh: AC di bus nomor 05 mati total..." rows="4" required></textarea>
            
            <button type="submit">Kirim Laporan Ke Dishub</button>
        </form>
    </section>

    <section id="status" class="card">
        <h3>Laporan Terbaru (Live Monitoring)</h3>
        <table width="100%" style="border-collapse: collapse; margin-top: 10px;">
            <thead>
                <tr style="background: #f1c40f; color: #2c3e50;">
                    <th style="padding: 10px;">Kategori</th>
                    <th>Deskripsi</th>
                    <th>Status Admin</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $tampil = mysqli_query($conn, "SELECT * FROM laporan_keluhan ORDER BY id DESC LIMIT 5");
                while($data = mysqli_fetch_array($tampil)){
                ?>
                <tr>
                    <td style="padding: 10px;"><b><?php echo $data['kategori']; ?></b></td>
                    <td><?php echo $data['deskripsi']; ?></td>
                    <td>
                        <?php echo ($data['status'] == 'Menunggu') ? '🟡 ' : '🟢 '; ?>
                        <?php echo $data['status']; ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>

    <section id="kepadatan" class="card">
        <h3>Pantau Kepadatan Bus</h3>
        <p>Pilih rute untuk melihat kondisi saat ini berdasarkan input petugas:</p>
        <select>
            <option>Koridor 1: Terminal KM 6 - Gambut</option>
            <option>Koridor 2: Banjarmasin - Banjarbaru</option>
        </select>
        <div class="status-bus" style="margin-top: 15px; padding: 15px; background: #fff5f5; border-radius: 8px; border: 1px solid #ffcccc;">
            <strong>Kondisi Terkini:</strong> 
            <span style="color: #e74c3c; font-weight: bold; font-size: 1.1em;">Padat Penumpang</span>
            <p style="font-size: 0.8em; color: #666; margin-top: 5px;">*Disarankan mencari alternatif waktu lain untuk kenyamanan</p>
        </div>
    </section>
</main>

    <footer>
        <p>&copy; 2026 BaktiBanua - Dinas Perhubungan Banjarmasin</p>
    </footer>

</body>
</html>