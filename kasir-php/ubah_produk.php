<?php
$id = $_GET['id'];

if (isset($_POST['nama_produk'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga_produk'];
    $stok = $_POST['stok_produk'];

    $query = mysqli_query($koneksi, "UPDATE tb_produk SET nama_produk = '$nama', harga_produk = '$harga', stok_produk = '$stok' WHERE id_produk = $id");

    if ($query) {
        echo '<script>alert("Data berhasil diubah"); location.href="?page=produk";</script>';
    } else {
        echo '<script>alert("Gagal mengubah data");</script>';
    }
}

$query = mysqli_query($koneksi, "SELECT * FROM tb_produk WHERE id_produk = $id");
$data = mysqli_fetch_array($query);
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Ubah Produk</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Ubah Produk</li>
    </ol>
    <a href="?page=produk" class="btn btn-warning">Kembali</a>
    <hr>
    <form action="" method="post">
        <table class="table table-bordered">
            <tr>
                <td>Nama Produk</td>
                <td><input class="form-control" type="text" name="nama_produk" value="<?php echo $data['nama_produk']; ?>" required></td>
            </tr>
            <tr>
                <td>Harga Produk</td>
                <td><input class="form-control" type="number" name="harga_produk" value="<?php echo $data['harga_produk']; ?>" required></td>
            </tr>
            <tr>
                <td>Stok Produk</td>
                <td><input class="form-control" type="number" name="stok_produk" value="<?php echo $data['stok_produk']; ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Cancel</button>
                </td>
            </tr>
        </table>
    </form>
</div>
