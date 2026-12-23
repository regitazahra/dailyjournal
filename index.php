<?php
include "koneksi.php";
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">My Daily Journal</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about-me">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
            <li class="nav-item d-flex align-items-center ms-lg-3 mt-2 mt-lg-0">
              <button id="btn-dark" type="button" class="btn btn-dark">
                <i class="bi bi-moon-stars-fill"></i> Dark
              </button>
            </li>
            <li class="nav-item d-flex align-items-center ms-lg-2 mt-2 mt-lg-0">
              <button id="btn-light" type="button" class="btn btn-danger">
                <i class="bi bi-brightness-high-fill"></i> Light
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <section id="hero" class="text-center text-sm-start p-5 bg-danger-subtle">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/teman.jpeg" class="img-fluid" width="300" alt="Hero" />
          <div>
            <h1 class="fw-bold display-4">Cerita Hari Ini, Kenangan Esok Hari</h1>
            <h4 class="lead display-6">
              Catatan harian untuk merekam perjalanan, jadwal kegiatan, dan cerita seru setiap harinya.
            </h4>
            <p id="tanggal-jam" class="mb-0"></p>
          </div>
        </div>
      </div>
    </section>

    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);

          while ($row = $hasil->fetch_assoc()) {
          ?>

            <div class="col">
              <div class="card h-100">
                <?php
                if (!empty($row['gambar']) && file_exists('img/' . $row['gambar'])) {
                ?>
                  <img
                    src="img/<?= $row['gambar'] ?>"
                    class="card-img-top object-fit-cover"
                    style="height: 220px"
                    alt="<?= $row['judul'] ?>"
                  />
                <?php
                }
                ?>
                <div class="card-body">
                  <h5 class="card-title"><?= $row['judul'] ?></h5>
                  <p class="card-text">
                    <?= $row['isi'] ?>
                  </p>
                </div>
                <div class="card-footer">
                  <small class="text-body-secondary">
                    <?= $row['tanggal'] ?>
                  </small>
                </div>
              </div>
            </div>

          <?php
          }
          ?>
        </div>
      </div>
    </section>

    <section id="gallery" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <div class="ratio ratio-16x9">
                <img src="img/kucing-oren.jpg" class="d-block w-100 object-fit-cover" alt="Si Oren Manja" />
              </div>
            </div>

            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/kucing-hitam.jpg" class="d-block w-100 object-fit-cover" alt="Anak Kucing Lucu" />
              </div>
            </div>

            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/kucing-kuning.jpg" class="d-block w-100 object-fit-cover" alt="Duduk Manis" />
              </div>
            </div>

            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/kucing-otol.jpg" class="d-block w-100 object-fit-cover" alt="Waktunya Tidur Siang" />
              </div>
            </div>

            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/hamster.jpg" class="d-block w-100 object-fit-cover" alt="Hamster Sembunyi" />
              </div>
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>

    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">schedule</h1>
        <div class="row g-4 justify-content-center">
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Senin</h5>
                <p class="card-text">Kuliah pagi, mengerjakan tugas, lalu mencatat jurnal harian sebelum tidur.</p>
              </div>
            </div>
          </div>
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Selasa</h5>
                <p class="card-text">Praktikum di kampus, diskusi kelompok, dan merapikan catatan kuliah.</p>
              </div>
            </div>
          </div>
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Rabu</h5>
                <p class="card-text">Belajar pemrograman web, mengerjakan project, dan bermain dengan kucing di rumah.</p>
              </div>
            </div>
          </div>
          <div class="col-6 col-sm-8">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Kamis</h5>
                <p class="card-text">Kuliah, mengerjakan tugas, dan menyiapkan materi untuk hari-hari berikutnya.</p>
              </div>
            </div>
          </div>
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Jumat-Sabtu</h5>
                <p class="card-text">Jumat sore istirahat dan menulis jurnal. Sabtu bersih-bersih rumah, merawat hewan peliharaan, dan jalan santai bersama teman.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="about-me" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">about me</h1>
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4">
          <img
            src="img/fotoku.jpeg"
            class="rounded-circle object-fit-cover flex-shrink-0"
            width="220"
            height="220"
            alt="Foto profil Anastasyia Zahra Regita"
          />
          <p class="mb-0 text-center text-sm-start">
            Halo, saya Anastasyia Zahra Regita, mahasiswa Teknik Informatika yang sedang belajar
            pemrograman berbasis web. Saya suka mencatat kegiatan sehari-hari lewat jurnal ini,
            menghabiskan waktu dengan kucing kesayangan, dan membuat website sederhana dengan
            HTML, CSS, dan Bootstrap. Semoga catatan harian ini bisa menjadi kenangan yang
            menyenangkan untuk dibaca kembali.
          </p>
        </div>
      </div>
    </section>

    <footer class="text-center p-5">
      <div>
        <a href="#"><i class="bi bi-instagram h2 p-2 text-body"></i></a>
        <a href="#"><i class="bi bi-twitter h2 p-2 text-body"></i></a>
        <a href="#"><i class="bi bi-whatsapp h2 p-2 text-body"></i></a>
      </div>
      <div>Anastasyia Zahra Regita &copy; 2026</div>
    </footer>

    <button
      id="scroll-top"
      type="button"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-4 p-0 d-none align-items-center justify-content-center"
      style="width: 48px; height: 48px; z-index: 1030"
      aria-label="Kembali ke atas"
    >
      <i class="bi bi-arrow-up"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      function tampilTanggalJam() {
        const sekarang = new Date();
        const tanggal = String(sekarang.getDate()).padStart(2, "0");
        const bulan = String(sekarang.getMonth() + 1).padStart(2, "0");
        const tahun = sekarang.getFullYear();
        const jam = String(sekarang.getHours()).padStart(2, "0");
        const menit = String(sekarang.getMinutes()).padStart(2, "0");
        const detik = String(sekarang.getSeconds()).padStart(2, "0");

        document.getElementById("tanggal-jam").innerHTML =
          tanggal + "/" + bulan + "/" + tahun + " " + jam + ":" + menit + ":" + detik;
      }

      tampilTanggalJam();
      setInterval(tampilTanggalJam, 1000);

      const tombolTop = document.getElementById("scroll-top");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 200) {
          tombolTop.classList.remove("d-none");
          tombolTop.classList.add("d-flex");
        } else {
          tombolTop.classList.remove("d-flex");
          tombolTop.classList.add("d-none");
        }
      });

      tombolTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      document.getElementById("btn-dark").addEventListener("click", function () {
        document.documentElement.setAttribute("data-bs-theme", "dark");
      });

      document.getElementById("btn-light").addEventListener("click", function () {
        document.documentElement.setAttribute("data-bs-theme", "light");
      });
    </script>
  </body>
</html>