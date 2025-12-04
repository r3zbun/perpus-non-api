<?php
//proteksi agar file tidak dapat diakses langsung
if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}


$sql = "SELECT * FROM buku ORDER BY id_buku DESC";
$result_buku = $mysqli->query($sql);

if (!$result_buku) {
    die("Query error: " . $mysqli->error);
}

$kategori_per_buku = [];
$sql_kategori = "
    SELECT bk.id_buku, kb.nama_kategori 
    FROM buku_kategori bk
    JOIN kategori kb ON bk.id_kategori = kb.id_kategori
";

$result_kategori = $mysqli->query($sql_kategori);
if ($result_kategori) {
    while ($row = $result_kategori->fetch_assoc()) {
        $kategori_per_buku[$row['id_buku']][] = $row['nama_kategori'];
    }
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Buku</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Daftar Buku</li>
    </ol>

    <div class="card mb-4">
        <div class="card-body">
            <a href="index.php?hal=tambah-buku" class="btn btn-primary mb-3">Tambah Buku Baru</a>
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th style="width:5%">#</th>
                        <th style="width:25%">Judul</th>
                        <th style="width:20%">Kategori</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1 ?>
                    <?php while ($row = $result_buku->fetch_assoc()) : ?>
                        <tr>
                            <td><?php echo $no ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if (!empty($row['cover_buku'])): ?>
                                        <img src="uploads/<?php echo $row['cover_buku']; ?>"
                                            alt="Cover Buku"
                                            width="50" height="70"
                                            style="object-fit: cover; border-radius: 5px; margin-right: 10px;">
                                    <?php else: ?>
                                        <div style="width:50px; height:70px; background:#ddd; border-radius:5px; margin-right:10px; display:flex; align-items:center; justify-content:center; color:#999;">
                                            No<br>Cover
                                        </div>
                                    <?php endif; ?>

                                    <div>
                                        <strong><?php echo htmlspecialchars($row['judul']); ?></strong><br>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php
                                if (isset($kategori_per_buku[$row['id_buku']])) {
                                    echo implode(', ', $kategori_per_buku[$row['id_buku']]);
                                } else {
                                    echo '<em>Tidak ada</em>';
                                }
                                ?>
                            </td>
                            <td><?php echo $row['penulis'] ?></td>
                            <td><?php echo $row['penerbit'] ?></td>
                            <td><?php echo $row['tahun_terbit'] ?></td>
                            <td><?php echo $row['stok'] ?></td>
                            <td>
                                <a href="index.php?hal=ubah-buku&id=<?php echo $row['id_buku'] ?>" class='btn btn-primary btn-sm'>Ubah</a>
                            </td>
                        </tr>
                    <?php $no++;
                    endwhile; ?>
                    <?php $mysqli->close(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>