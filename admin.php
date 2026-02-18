<?php
include 'koneksi.php'; // Menghubungkan ke database

// LOGIKA UPDATE STATUS
if (isset($_GET['aksi']) && $_GET['aksi'] == 'update') {
    $id = $_GET['id'];
    mysqli_query($conn, "UPDATE laporan_keluhan SET status='Selesai' WHERE id='$id'");
    header("Location: admin.php");
}

// LOGIKA HAPUS DATA
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM laporan_keluhan WHERE id='$id'");
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - BaktiBanua</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        .admin-table th, .admin-table td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .sidebar { background: #2c3e50; color: white; padding: 20px; height: 100vh; width: 200px; position: fixed; }
        .main-content { margin-left: 240px; padding: 20px; }
        
        /* Gaya untuk Lencana Urgensi */
        .badge-urgensi { padding: 5px 10px; border-radius: 20px; color: white; font-size: 0.8em; font-weight: bold; }
        .bg-tinggi { background: #e74c3c; } /* Merah */
        .bg-sedang { background: #e67e22; } /* Oranye */
        .bg-rendah { background: #f1c40f; color: #2c3e50; } /* Kuning */
        
        .btn-status { background: #27ae60; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px; text-decoration: none; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>BaktiBanua Admin</h2>
        <hr>
        <p><a href="admin.php" style="color: white; text-decoration: none;">📊 Dashboard</a></p>
        <p><a href="#laporan-masuk" style="color: white; text-decoration: none;">📩 Laporan Masuk</a></p>
        <p><a href="https://transportasi.banjarmasinkota.go.id/" target="_blank" style="color: white; text-decoration: none;">🚌 Pantau Bus</a></p>
        <br><br>
        <a href="login.php" style="color: #e74c3c; text-decoration: none;">Logout</a>
    </div>

    <div class="main-content">
        <header class="card">
            <h2>Panel Pengelolaan Keluhan (Dishub)</h2>
            <p>Sistem otomatis menentukan prioritas berdasarkan jenis keluhan.</p>
        </header>

        <section class="card" id="laporan-masuk">
            <h3>Daftar Laporan Berdasarkan Urgensi</h3>
            <table class="admin-table">
                <thead>
                    <tr style="background: #ecf0f1;">
                        <th>ID</th>
                        <th>Kategori</th>
                        <th>Keluhan</th>
                        <th>Urgensi (AI)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Ambil data dari database
                    $sql = mysqli_query($conn, "SELECT * FROM laporan_keluhan ORDER BY id DESC");
                    while($data = mysqli_fetch_array($sql)) {
                        
                        // LOGIKA PENENTUAN URGENSI
                        $urgensi = "Rendah";
                        $kelas_bg = "bg-rendah";

                        if ($data['kategori'] == 'Keamanan' || $data['kategori'] == 'Perilaku') {
                            $urgensi = "Tinggi (Prioritas)";
                            $kelas_bg = "bg-tinggi";
                        } elseif ($data['kategori'] == 'AC' || $data['kategori'] == 'Fasilitas') {
                            $urgensi = "Sedang";
                            $kelas_bg = "bg-sedang";
                        }
                    ?>
                    <tr>
                        <td>#<?php echo $data['id']; ?></td>
                        <td><b><?php echo $data['kategori']; ?></b></td>
                        <td><?php echo $data['deskripsi']; ?></td>
                        <td>
                            <span class="badge-urgensi <?php echo $kelas_bg; ?>">
                                <?php echo $urgensi; ?>
                            </span>
                        </td>
                        <td><strong><?php echo $data['status']; ?></strong></td>
                        <td>
                            <?php if($data['status'] == 'Menunggu') { ?>
                                <a href="admin.php?aksi=update&id=<?php echo $data['id']; ?>" class="btn-status">Selesaikan</a>
                            <?php } else { echo "✅"; } ?>
                            
                            <a href="admin.php?aksi=hapus&id=<?php echo $data['id']; ?>" 
                               style="color: #e74c3c; margin-left: 10px; font-size: 0.8em;" 
                               onclick="return confirm('Hapus laporan ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </div>

</body>
</html>