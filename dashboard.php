<?php
//hitung jumlah data article
$hasil_article = $conn->query("SELECT COUNT(*) AS total FROM article");
$jumlah_article = $hasil_article->fetch_assoc()['total'];

//gallery belum dikerjakan, jadi ditampilkan 0 dulu
$jumlah_gallery = 0;
?>
<h4 class="lead display-6 pb-3 border-bottom border-danger-subtle">Dashboard</h4>
<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
  <!-- card article begin -->
  <div class="col">
    <div class="card border border-danger-subtle mb-3 shadow" style="max-width: 18rem">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div class="p-3">
            <h5 class="card-title"><i class="bi bi-newspaper"></i> Article</h5>
          </div>
          <div class="p-3">
            <span class="badge rounded-pill text-bg-danger fs-2"><?php echo $jumlah_article; ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- card article end -->

  <!-- card gallery begin -->
  <div class="col">
    <div class="card border border-danger-subtle mb-3 shadow" style="max-width: 18rem">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div class="p-3">
            <h5 class="card-title"><i class="bi bi-camera"></i> Gallery</h5>
          </div>
          <div class="p-3">
            <span class="badge rounded-pill text-bg-danger fs-2"><?php echo $jumlah_gallery; ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- card gallery end -->
</div>
