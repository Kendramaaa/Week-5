<?php
include 'koneksi.php';

// Proses Simpan (Create & Update) + Upload File
if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_produk'];
    $deskripsi = $_POST['deskripsi'];

    $foto = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $path = "upload/" . $foto;

    if (!empty($foto)) {
        move_uploaded_file($tmp, $path);
        $query_file = ", gambar='$foto'";
    } else {
        $query_file = "";
    }

    if ($id == "") {
        // Insert Baru
        mysqli_query($conn, "INSERT INTO produk (nama_produk, deskripsi, gambar) VALUES ('$nama', '$deskripsi', '$foto')");
    } else {
        // Update Data
        mysqli_query($conn, "UPDATE produk SET nama_produk='$nama', deskripsi='$deskripsi' $query_file WHERE id='$id'");
    }
    header("Location: index.php");
}

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");
    header("Location: index.php");
}

// Ambil data untuk Edit
$e_id = $e_nama = $e_desk = "";
if (isset($_GET['edit'])) {
    $res = mysqli_query($conn, "SELECT * FROM produk WHERE id='" . $_GET['edit'] . "'");
    $data = mysqli_fetch_array($res);
    $e_id = $data['id'];
    $e_nama = $data['nama_produk'];
    $e_desk = $data['deskripsi'];
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Aplikasi CRUD & Upload</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 11px;
            text-align: left;
        }

        .form-section {
            background: #f4f4f4;
            padding: 20px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <h2>Dashboard</h2>

    <div class="form-section">
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $e_id ?>">
            <p>Nama Produk: <br><input type="text" name="nama_produk" value="<?= $e_nama ?>" required></p>
            <p>Deskripsi: <br><textarea name="deskripsi"><?= $e_desk ?></textarea></p>
            <p>Upload Gambar: <br><input type="file" name="gambar"></p>
            <button type="submit" name="simpan">Simpan Data & Upload</button>
            <?php if ($e_id != ""): ?> <a href="index.php">Batal</a> <?php endif; ?>
        </form>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $tampil = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
        while ($r = mysqli_fetch_array($tampil)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><img src="upload/<?= $r['gambar'] ?>" width="50"></td>
                <td><?= $r['nama_produk'] ?></td>
                <td><?= $r['deskripsi'] ?></td>
                <td>
                    <a href="?edit=<?= $r['id'] ?>">Edit</a> |
                    <a href="?hapus=<?= $r['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</body>

</html>