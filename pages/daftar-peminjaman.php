<?php
//proteksi agar file tidak dapat diakses langsung
if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

$sql = "SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, p.status, a.nama_lengkap
        FROM peminjaman p
        JOIN anggota a ON p.id_anggota = a.id_anggota
        ORDER BY p.id_peminjaman DESC";
$result = $mysqli->query($sql);

if (!$result) {
    die("Query error: " . $mysqli->error);
}

// Ambil buku per peminjaman
$buku_per_peminjaman = [];
$sql_buku = "SELECT pb.id_peminjaman, b.judul
             FROM peminjaman_buku pb
             JOIN buku b ON pb.id_buku = b.id_buku";
$result_buku = $mysqli->query($sql_buku);
if ($result_buku) {
    while ($row = $result_buku->fetch_assoc()) {
        $buku_per_peminjaman[$row['id_peminjaman']][] = $row['judul_buku'];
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
                        <th style="width:25%">Nama Anggota</th>
                        <th style="width:20%">Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($row = $result->fetch_assoc()) : ?>
                        <tr>
                            <td><?php echo $no ?></td>
                            <td><?php echo $row['nama_lengkap'] ?></td>
                            <td>
                                <ul>
                                    <?php if (isset($buku_per_peminjaman[$row['id_peminjaman']])) : ?>
                                        <?php foreach ($buku_per_peminjaman[$row['id_peminjaman']] as $buku) : ?>
                                            <li><?php echo $buku ?></li>
                                        <?php endforeach ?>
                                    <?php endif ?>
                                </ul>
                            </td>
                            <td><?php echo $row['tanggal_pinjam'] ?></td>
                            <td><?php echo $row['tanggal_kembali'] ?></td>
                            <td><?php echo $row['status'] ?></td>
                            <td>
                                <a href="index.php?hal=ubah-buku&id=<?php echo $row['id_buku'] ?>" class='btn btn-primary btn-sm'>Ubah</a>
                            </td>
                        </tr>
                    <?php $no++;
                    endwhile ?>
                </tbody>
            </table>
        </div>
    </div>
</div>