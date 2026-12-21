<?php
include "koneksi.php";

// membaca database langsung dengan PHP dan
// menampilkan barisnya dalam tabel. Tampilannya memakai Bootstrap.

// titik dengan koordinat 0 dianggap data kosong
$hasil = mysqli_query($conn, "SELECT * FROM wisata WHERE lon <> 0 AND lat <> 0 ORDER BY nama");

$warna = ['Pantai' => '#0d6efd', 'Budaya dan Sejarah' => '#6f42c1', 'Rekreasi' => '#fd7e14', 'Pemandangan' => '#198754'];
$ikon  = ['Pantai' => '🏖️', 'Budaya dan Sejarah' => '🏛️', 'Rekreasi' => '🎡', 'Pemandangan' => '🌅'];

$baris = [];
$hitungKat = [];
$daftarKec = [];
while ($r = mysqli_fetch_assoc($hasil)) {
    $baris[] = $r;
    $k = $r['kategori'];
    $hitungKat[$k] = ($hitungKat[$k] ?? 0) + 1;
    if ($r['kecamatan']) $daftarKec[$r['kecamatan']] = true;
}
ksort($daftarKec);

function t($v) {
    return ($v === null || $v === '') ? '<span class="text-muted">-</span>' : htmlspecialchars($v);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tabel Data | BadungExplore</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .kepala { background: var(--sand); padding: 3rem 0 4.5rem; }
    .kepala h1 { font-size: clamp(2rem, 4vw, 2.8rem); font-weight: 700; }
    .kepala p { color: var(--muted); max-width: 600px; margin: 0; }

    .ringkas { margin-top: -2.8rem; }
    .kartu-ringkas {
      --c: var(--teal);
      display: flex;
      align-items: center;
      gap: .9rem;
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 18px;
      padding: 1rem 1.2rem;
      box-shadow: 0 10px 24px rgba(18, 64, 60, .08);
      height: 100%;
      transition: transform .2s;
    }
    .kartu-ringkas:hover { transform: translateY(-4px); }
    .kartu-ringkas .ico {
      width: 46px; height: 46px;
      border-radius: 14px;
      display: grid; place-items: center;
      font-size: 1.4rem;
      background: color-mix(in srgb, var(--c) 14%, white);
    }
    .kartu-ringkas b { display: block; font-family: 'Fraunces', Georgia, serif; font-size: 1.6rem; line-height: 1; color: var(--c); }
    .kartu-ringkas span { color: var(--muted); font-size: .85rem; font-weight: 600; }

    .kontrol .form-control, .kontrol .form-select { border-radius: 12px; border-color: var(--line); }
    .kontrol .form-control:focus, .kontrol .form-select:focus {
      border-color: var(--coral);
      box-shadow: 0 0 0 .2rem rgba(232, 89, 12, .15);
    }
    .chip {
      border: 1px solid var(--line);
      background: #fff;
      color: var(--teal);
      border-radius: 999px;
      padding: .35rem .95rem;
      font-weight: 600;
      font-size: .88rem;
      transition: all .2s;
    }
    .chip:hover { border-color: var(--coral); }
    .chip.on { background: var(--teal); border-color: var(--teal); color: #fff; }

    .kotak-tabel {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 28px rgba(18, 64, 60, .07);
    }
    .tabel-be { margin: 0; }
    .tabel-be thead th {
      background: var(--teal);
      color: #fff;
      font-weight: 600;
      font-size: .85rem;
      white-space: nowrap;
      padding: .95rem .9rem;
      border: 0;
    }
    .tabel-be thead th[data-sort] { cursor: pointer; user-select: none; }
    .tabel-be thead th[data-sort]:hover { background: var(--teal-soft); }
    .tabel-be thead th[data-dir="asc"]::after { content: " ▲"; font-size: .65rem; }
    .tabel-be thead th[data-dir="desc"]::after { content: " ▼"; font-size: .65rem; }
    .tabel-be tbody td { padding: .85rem .9rem; vertical-align: middle; border-color: #f2ead9; font-size: .92rem; }
    .tabel-be tbody tr { transition: background .15s; }
    .tabel-be tbody tr:hover { background: #fff5e6; }
    .lencana {
      --c: #0d6efd;
      display: inline-block;
      font-size: .76rem;
      font-weight: 700;
      padding: .25rem .7rem;
      border-radius: 999px;
      background: color-mix(in srgb, var(--c) 14%, white);
      color: var(--c);
      white-space: nowrap;
    }
    .btn-peta {
      font-size: .8rem;
      font-weight: 700;
      border-radius: 999px;
      padding: .3rem .85rem;
      border: 1px solid var(--coral);
      color: var(--coral);
      text-decoration: none;
      white-space: nowrap;
      transition: all .2s;
    }
    .btn-peta:hover { background: var(--coral); color: #fff; }
    .koord-sel { font-family: monospace; font-size: .8rem; color: var(--muted); white-space: nowrap; }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg sticky-top nav-be" id="nav">
    <div class="container">
      <a class="brand" href="index.html">
        <span class="brand-mark">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="#fff"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
        </span>
        <span>Badung<b>Explore</b></span>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="index.html">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="peta.html">Peta</a></li>
          <li class="nav-item"><a class="nav-link" href="tabel.php">Tabel</a></li>
          <li class="nav-item ms-lg-2 mt-2 mt-lg-0"><a class="btn btn-coral btn-sm" href="peta.html">Buka Peta</a></li>
        </ul>
      </div>
    </div>
    <div class="nav-progress" id="navProgress"></div>
  </nav>

  <header class="kepala">
    <div class="container">
      <h1>Data Objek Wisata</h1>
      <p>Seluruh data diambil dari database MySQL. Cari, saring, dan urutkan, lalu klik tombol peta untuk melihat lokasinya.</p>
    </div>
  </header>

  <div class="container ringkas">
    <div class="row g-3">
      <div class="col-6 col-lg">
        <div class="kartu-ringkas"><div class="ico">📊</div><div><b><?= count($baris) ?></b><span>Total wisata</span></div></div>
      </div>
      <?php foreach ($warna as $nama => $c) { ?>
      <div class="col-6 col-lg">
        <div class="kartu-ringkas" style="--c:<?= $c ?>">
          <div class="ico"><?= $ikon[$nama] ?></div>
          <div><b><?= $hitungKat[$nama] ?? 0 ?></b><span><?= $nama ?></span></div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>

  <main class="container my-4 pb-5">
    <div class="kontrol row g-2 align-items-center mb-3">
      <div class="col-lg-5"><input type="text" id="cari" class="form-control" placeholder="🔎 Cari nama, kategori, atau kecamatan..."></div>
      <div class="col-lg-3">
        <select id="kec" class="form-select">
          <option value="">Semua kecamatan</option>
          <?php foreach ($daftarKec as $k => $_) { ?>
          <option><?= htmlspecialchars($k) ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="col-lg-4 text-lg-end"><span id="jumlah" class="small fw-semibold text-muted"></span></div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
      <button class="chip on" data-kat="">Semua</button>
      <?php foreach ($warna as $nama => $c) { ?>
      <button class="chip" data-kat="<?= $nama ?>"><?= $ikon[$nama] ?> <?= $nama ?></button>
      <?php } ?>
    </div>

    <div class="kotak-tabel">
      <div class="table-responsive">
        <table class="table tabel-be" id="tbl">
          <thead>
            <tr>
              <th>No</th>
              <th data-sort="1">Nama</th>
              <th data-sort="2">Kategori</th>
              <th data-sort="3">Kecamatan</th>
              <th>Jam Buka</th>
              <th>Harga Tiket</th>
              <th>Telepon</th>
              <th>Koordinat</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($baris as $i => $r) {
              $c = $warna[$r['kategori']] ?? '#6c757d'; ?>
            <tr data-kat="<?= htmlspecialchars($r['kategori']) ?>" data-kec="<?= htmlspecialchars($r['kecamatan']) ?>">
              <td class="no"><?= $i + 1 ?></td>
              <td class="fw-semibold"><?= t($r['nama']) ?></td>
              <td><span class="lencana" style="--c:<?= $c ?>"><?= htmlspecialchars($r['kategori']) ?></span></td>
              <td><?= t($r['kecamatan']) ?></td>
              <td><?= t($r['jam_buka']) ?></td>
              <td><?= t($r['harga_tiket']) ?></td>
              <td><?= t($r['telepon']) ?></td>
              <td class="koord-sel"><?= round($r['lon'], 5) ?>, <?= round($r['lat'], 5) ?></td>
              <td><a class="btn-peta" href="peta.html?lokasi=<?= urlencode($r['nama']) ?>">Lihat di peta</a></td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <div id="kosong" class="text-center text-muted py-5 d-none">Tidak ada data yang cocok dengan pencarianmu.</div>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>Pemrograman Geospasial Web | Dewi Ajeng Khoerun Nisa | 25/567670/SV/27227</p>
      <small>Data wisata dari OpenStreetMap contributors, batas wilayah dari Ina-Geoportal (BIG)</small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    const tbody = document.querySelector('#tbl tbody');
    let rows = [...tbody.querySelectorAll('tr')];
    const jumlah = document.getElementById('jumlah');
    const kosong = document.getElementById('kosong');
    let kat = '';
    let kec = '';
    let kata = '';

    // tampilkan baris yang cocok dengan semua filter, nomor dihitung ulang
    function terapkan() {
      let n = 0;
      rows.forEach(tr => {
        const cocok = (!kat || tr.dataset.kat === kat) &&
                      (!kec || tr.dataset.kec === kec) &&
                      tr.textContent.toLowerCase().includes(kata);
        tr.style.display = cocok ? '' : 'none';
        if (cocok) { n++; tr.querySelector('.no').textContent = n; }
      });
      jumlah.textContent = n + ' dari ' + rows.length + ' objek wisata';
      kosong.classList.toggle('d-none', n > 0);
    }

    document.getElementById('cari').addEventListener('input', e => { kata = e.target.value.toLowerCase(); terapkan(); });
    document.getElementById('kec').addEventListener('change', e => { kec = e.target.value; terapkan(); });

    document.querySelectorAll('.chip').forEach(b => b.addEventListener('click', () => {
      document.querySelectorAll('.chip').forEach(x => x.classList.remove('on'));
      b.classList.add('on');
      kat = b.dataset.kat;
      terapkan();
    }));

    // klik judul kolom untuk mengurutkan
    document.querySelectorAll('th[data-sort]').forEach(th => th.addEventListener('click', () => {
      const i = +th.dataset.sort;
      const naik = th.dataset.dir !== 'asc';
      document.querySelectorAll('th[data-sort]').forEach(x => x.dataset.dir = '');
      th.dataset.dir = naik ? 'asc' : 'desc';
      rows.sort((a, b) => {
        const x = a.children[i].textContent.trim();
        const y = b.children[i].textContent.trim();
        return naik ? x.localeCompare(y, 'id') : y.localeCompare(x, 'id');
      });
      rows.forEach(r => tbody.appendChild(r));
      terapkan();
    }));

    terapkan();
  </script>
</body>

</html>