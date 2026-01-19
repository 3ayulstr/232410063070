<?php
// Sertakan file header, yang juga akan memulai sesi dan mengecek status login
require_once '../includes/header.php';

// Sertakan koneksi database
require_once '../includes/koneksi.php';

// Cek Pesan Sukses dari Login
if (isset($_SESSION['test_success'])) {
    echo '<div class="alert alert-success">' . $_SESSION['test_success'] . '</div>';
    unset($_SESSION['test_success']); // Hapus agar tidak muncul lagi
}

// Cek Sesi UserID di halaman ini
if (!isset($_SESSION['userid']) || empty($_SESSION['userid']) || $_SESSION['userid'] == 0) {
    echo '<div class="alert alert-danger">
              ERROR: Sesi UserID hilang atau bernilai 0 di halaman Dashboard.
          </div>';
}
// Handle tambah/edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $telepon = $_POST['telepon'] ?? '';
    $jk = $_POST['jenis_kelamin'] ?? '';
    $foto = '';

    // Upload foto
    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir);
        $fileName = time() . "_" . basename($_FILES['foto']['name']);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile)) {
            $foto = $fileName;
        }
    }

    // Tambah baru
    if (empty($id)) {
        $stmt = $koneksi->prepare("INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon, jenisKelamin, foto) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nama, $alamat, $telepon, $jk, $foto);
        $stmt->execute();
    } 
    // Edit data
    else {
        if ($foto) {
            $stmt = $koneksi->prepare("UPDATE pelanggan SET NamaPelanggan=?, Alamat=?, NomorTelepon=?, jenisKelamin=?, foto=? WHERE PelangganID=?");
            $stmt->bind_param("sssssi", $nama, $alamat, $telepon, $jk, $foto, $id);
        } else {
            $stmt = $koneksi->prepare("UPDATE pelanggan SET NamaPelanggan=?, Alamat=?, NomorTelepon=?, jenisKelamin=? WHERE PelangganID=?");
            $stmt->bind_param("ssssi", $nama, $alamat, $telepon, $jk, $id);
        }
        $stmt->execute();
    }

    header("Location: pelanggan.php");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $koneksi->query("DELETE FROM pelanggan WHERE PelangganID='$id'");
    header("Location: pelanggan.php");
    exit;
}

// Ambil data
$data = $koneksi->query("SELECT * FROM pelanggan ORDER BY PelangganID ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Halaman Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .form-control, .form-select {
            min-width: 0;
        }
        .table img {
            border-radius: 0.25rem;
            object-fit: cover;
            height: 60px;
            width: 60px;
        }
        @media (max-width: 575.98px) {
            form.d-flex {
                flex-direction: column !important;
                gap: 1rem !important;
            }
            form.d-flex > * {
                width: 100% !important;
            }
            .table-responsive {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Halaman Pelanggan</h2>
        <p class="text-muted">Kelola data pelanggan Anda dengan mudah</p>
    </div>

    <!-- Form Tambah / Edit -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" class="d-flex gap-2 flex-wrap align-items-center justify-content-center">
                <input type="hidden" name="id" id="id">
                <input type="text" name="nama" id="nama" class="form-control flex-grow-1" placeholder="Nama" required />
                <input type="text" name="alamat" id="alamat" class="form-control flex-grow-1" placeholder="Alamat" />
                <input type="text" name="telepon" id="telepon" class="form-control flex-grow-1" placeholder="Telepon" />
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-select flex-grow-1">
                    <option value="">Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
                <input type="file" name="foto" id="foto" class="form-control flex-grow-1" accept="image/*" />
                <button type="submit" class="btn btn-primary px-4">Simpan</button>
            </form>
        </div>
    </div>

    <!-- Tabel Data Pelanggan -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>Nomor Telepon</th>
                            <th>Jenis Kelamin</th>
                            <th>Foto</th>
                            <th style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="text-start"><?= htmlspecialchars($row['NamaPelanggan']) ?></td>
                            <td class="text-start"><?= htmlspecialchars($row['Alamat']) ?></td>
                            <td><?= htmlspecialchars($row['NomorTelepon']) ?></td>
                            <td><?= htmlspecialchars($row['JenisKelamin']) ?></td>
                            <td>
                                <?php if ($row['Foto'] && file_exists("uploads/" . $row['Foto'])): ?>
                                    <img src="uploads/<?= $row['Foto'] ?>" alt="Foto <?= htmlspecialchars($row['NamaPelanggan']) ?>" />
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada foto</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm me-1 mb-1" 
                                    onclick="editData('<?= $row['PelangganID'] ?>','<?= htmlspecialchars($row['NamaPelanggan'], ENT_QUOTES) ?>','<?= htmlspecialchars($row['Alamat'], ENT_QUOTES) ?>','<?= htmlspecialchars($row['NomorTelepon'], ENT_QUOTES) ?>','<?= $row['JenisKelamin'] ?>')">
                                    Edit
                                </button>
                                <a href="?hapus=<?= $row['PelangganID'] ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Hapus pelanggan ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($data->num_rows == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">Tidak ada data pelanggan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function editData(id, nama, alamat, telepon, jenisKelamin) {
    document.getElementById('id').value = id;
    document.getElementById('nama').value = nama;
    document.getElementById('alamat').value = alamat;
    document.getElementById('telepon').value = telepon;
    document.getElementById('jenis_kelamin').value = jenisKelamin;
    // Scroll to form when edit button clicked
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>