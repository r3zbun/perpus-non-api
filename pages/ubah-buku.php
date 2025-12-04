<?php
//proteksi agar file tidak dapat diakses langsung
if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM buku WHERE id_buku = ?";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $buku = $result->fetch_assoc();
            } else {
                echo "Data buku tidak ditemukan.";
                exit();
            }
        } else {
            echo "Error.";
            exit();
        }
        $stmt->close();
    }
} else {
    header("location: index.php?hal=daftar-buku");
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];

    $cover_name = $buku['cover_buku'];
    if (!empty($_FILES['cover']['name'])) {
        $target_dir = "uploads/";

        $file_name = time() . "_" . basename($_FILES['cover']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['cover']['tmp_name'], $target_file)) {
            $cover_name = $file_name;
            // hapus cover lama kalau ada
            if (!empty($buku['cover_buku']) && file_exists($target_dir . $buku['cover_buku'])) {
                unlink($target_dir . $buku['cover_buku']);
            }
        }
    }

    $sql = "UPDATE buku SET judul = ?, penulis = ?, penerbit = ?, tahun_terbit = ?, stok = ?, cover_buku = ? WHERE id_buku = ?";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("sssiisi", $judul, $penulis, $penerbit, $tahun_terbit, $stok, $cover_name, $id);

        if ($stmt->execute()) {
            // hapus dulu relasi kategori lama
            $mysqli->query("DELETE FROM buku_kategori WHERE id_buku = $id");
            // masukkan kategori baru
            if (!empty($_POST['kategori'])) {
                $stmt_kat = $mysqli->prepare("INSERT INTO buku_kategori (id_buku, id_kategori) VALUES (?, ?)");
                foreach ($_POST['kategori'] as $id_kat) {
                    $stmt_kat->bind_param("ii", $id, $id_kat);
                    $stmt_kat->execute();
                }
                $stmt_kat->close();
            }

            $pesan = "Data buku berhasil diperbarui.";
            // refresh data buku agar perubahan langsung terlihat
            $result = $mysqli->query("SELECT * FROM buku WHERE id_buku = $id");
            $buku = $result->fetch_assoc();
        } else {
            $pesan_error = "Gagal memperbarui buku.";
        }
        $stmt->close();
    } else {
        $pesan_error = "Kesalahan dalam query update.";
    }
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tambah Buku</li>
    </ol>

    <?php if (!empty($pesan)) : ?>
        <div class="alert alert-success" role="alert">
            <?php echo $pesan ?>
        </div>
    <?php endif ?>

    <?php if (!empty($pesan_error)) : ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $pesan_error ?>
        </div>
    <?php endif ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" id="judul" value="<?php echo $buku['judul'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori Buku</label><br>
                    <?php
                    // Ambil semua kategori yang ada
                    $sql = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
                    $result_kategori = $mysqli->query($sql);

                    // Ambil kategori yang sudah dimiliki buku ini
                    $kategori_buku = [];
                    $sql_kat = "SELECT id_kategori FROM buku_kategori WHERE id_buku = ?";
                    if ($stmt_kat = $mysqli->prepare($sql_kat)) {
                        $stmt_kat->bind_param("i", $id);
                        $stmt_kat->execute();
                        $result_kat = $stmt_kat->get_result();
                        while ($row_kat = $result_kat->fetch_assoc()) {
                            $kategori_buku[] = $row_kat['id_kategori'];
                        }
                        $stmt_kat->close();
                    }
                    ?>

                    <?php while ($kat = $result_kategori->fetch_assoc()) : ?>
                        <label class='me-3'>
                            <input type='checkbox'
                                name='kategori[]'
                                value='<?php echo $kat['id_kategori'] ?>'
                                <?php echo in_array($kat['id_kategori'], $kategori_buku) ? 'checked' : ''; ?>>
                            <?php echo $kat['nama_kategori'] ?>
                        </label>
                    <?php endwhile ?>
                </div>
                <div class="mb-3">
                    <label for="penulis" class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-control" id="penulis" value="<?php echo $buku['penulis'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="penerbit" class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" id="penerbit" value="<?php echo $buku['penerbit'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control" id="tahun_terbit" value="<?php echo $buku['tahun_terbit'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" id="stok" value="<?php echo $buku['stok'] ?>" required>
                </div>
                <div class="mb-3">
                    <img src="uploads/<?php echo $buku['cover_buku'] ?>" width="100" height="140" />
                </div>
                <div class="mb-3">
                    <label for="cover" name="cover" class="form-label">Ganti Cover</label>
                    <input class="form-control" name="cover" type="file" id="cover">
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="index.php?hal=daftar-buku" class="btn btn-danger">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>