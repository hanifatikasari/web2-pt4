<div class="container-fluid px-4">
  <h1 class="mt-4">Penjualan</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Penjualan</li>
  </ol>
  <a href="?page=tambah_penjualan" class="btn btn-primary mb-3">Data Penjualan</a>
  <hr>
  <table class="table table-bordered">
      <tr>
          <th>No</th>
          <th>Tanggal Penjualan</th>
          <th>Nama Pelanggan</th>
          <th>Total Harga</th>
          <th>Aksi</th>
      </tr>
      <?php
      $no = 1;
      //ambil data dari tb_pelanggan join tb_penjualan
      $query = mysqli_query($koneksi, "SELECT * FROM  tb_penjualan LEFT JOIN tb_pelanggan ON tb_pelanggan.id_pelanggan = tb_penjualan.id_pelanggan");
      while ($data = mysqli_fetch_array($query)) { 
      ?>
      <tr>
          <td><?php echo $no; ?></td>
          <td><?php echo $data['tanggal_penjualan']; ?></td>
          <td><?php echo $data['nama_pelanggan']; ?></td>
          <td><?php echo $data['total_harga']; ?></td>
          <td>
              <a href="?page=detail_penjualan&id=<?php echo $data['id_penjualan']; ?>" class="btn btn-warning btn-sm">Detail</a>
              <a href="?page=hapus_penjualan&id=<?php echo $data['id_penjualan']; ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</a>
          </td>
      </tr>
      <?php
      $no++;
      } 
      ?>
  </table>
</div>
