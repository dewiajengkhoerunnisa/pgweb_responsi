<div align="center">

# 🏝️ BadungExplore

### WebGIS Persebaran Objek Wisata Kabupaten Badung, Bali

Pantai, pura, museum, taman rekreasi, sampai titik terbaik melihat matahari terbenam, semuanya dalam satu peta interaktif.

[![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)](https://developer.mozilla.org/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)](https://developer.mozilla.org/docs/Web/CSS)
[![Bootstrap](https://img.shields.io/badge/Bootstrap_5-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![Leaflet](https://img.shields.io/badge/Leaflet-199900?logo=leaflet&logoColor=white)](https://leafletjs.com)
[![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)
[![GeoServer](https://img.shields.io/badge/GeoServer_WMS-2F6E8E)](https://geoserver.org)
[![ArcGIS Pro](https://img.shields.io/badge/ArcGIS_Pro-2C7AC3)](https://www.esri.com/en-us/arcgis/products/arcgis-pro/overview)

<br>

[![Peta interaktif](assets/img/peta.png)](assets/img/peta.png)

</div>

<br>

## ✨ Tentang Produk

Badung adalah salah satu pusat pariwisata Bali, tetapi informasi lokasi wisatanya tersebar di banyak sumber. **BadungExplore** mengumpulkannya dalam satu WebGIS tematik: wisatawan bisa mencari tempat, menyaring berdasarkan kategori, melihat jam buka dan harga tiket, lalu langsung menuju lokasinya lewat tombol rute.

Produk ini dibuat sebagai project akhir responsi **Praktikum Pemrograman Geospasial: Web**, Sarjana Terapan Sistem Informasi Geografis, Sekolah Vokasi, Universitas Gadjah Mada.

<br>

## 🗂️ Isi Produk

<table>
  <tr>
    <th width="22%">Halaman</th>
    <th>Fungsi</th>
  </tr>
  <tr>
    <td><b>Beranda</b><br><code>index.html</code></td>
    <td>Pengenalan produk, statistik data dari database, kartu kategori, dan destinasi pilihan</td>
  </tr>
  <tr>
    <td><b>Peta</b><br><code>peta.html</code></td>
    <td>Peta interaktif dengan marker per kategori, pencarian, filter, heatmap, dan layer batas kecamatan</td>
  </tr>
  <tr>
    <td><b>Tabel</b><br><code>tabel.php</code></td>
    <td>Data wisata dari MySQL yang bisa dicari, difilter, dan diurutkan</td>
  </tr>
</table>

<br>

## 🚀 Fitur

| | Fitur | Keterangan |
|:-:|---|---|
| 📍 | **Marker berikon** | Empat kategori dengan warna dan ikon berbeda: Pantai, Budaya dan Sejarah, Rekreasi, Pemandangan |
| 🪧 | **Popup informasi** | Kecamatan, jam buka, telepon, harga tiket, deskripsi, tautan website, dan tombol rute ke Google Maps |
| 🔎 | **Cari dan saring** | Cari nama atau kecamatan, lalu saring per kategori dengan satu klik |
| 🧭 | **Terdekat dari saya** | Daftar wisata diurutkan berdasarkan jarak dari posisi pengguna |
| 🔥 | **Heatmap** | Melihat area dengan objek wisata paling padat |
| 🗺️ | **Layer WMS** | Batas kecamatan dari GeoServer, tampil di atas peta dasar |
| 🛰️ | **Tiga peta dasar** | OpenStreetMap, Peta Terang, dan Citra Satelit |
| 🧰 | **Kontrol tambahan** | Koordinat yang mengikuti kursor, minimap, skala, dan mode layar penuh |

<br>

## 🛠️ Teknologi

| Lapisan | Yang dipakai |
|---|---|
| Tampilan | HTML5, CSS3, Bootstrap 5.3, font Fraunces dan Plus Jakarta Sans |
| Peta | Leaflet JS 1.9.4 |
| Plugin Leaflet | [Leaflet.markercluster](https://github.com/Leaflet/Leaflet.markercluster), [Leaflet-MiniMap](https://github.com/Norkart/Leaflet-MiniMap), [Leaflet.fullscreen](https://github.com/Leaflet/Leaflet.fullscreen), [Leaflet.heat](https://github.com/Leaflet/Leaflet.heat) |
| Basis data | MySQL (phpMyAdmin) |
| Server | Apache dan PHP (XAMPP) |
| Layanan peta | GeoServer (WMS) |
| Olah data spasial | ArcGIS Pro |

<br>

## 📚 Sumber Data

| Data | Sumber |
|---|---|
| Titik objek wisata | OpenStreetMap contributors, diambil lewat Overpass Turbo |
| Batas kecamatan | Ina-Geoportal, Badan Informasi Geospasial (RBI skala 1:25.000) |
| Jam buka, tiket, telepon | Situs resmi dan artikel wisata. Tarif hanya acuan dan bisa berubah |

Titik dari OpenStreetMap dipilih dan dibersihkan secara manual, lalu dikelompokkan ke dalam empat kategori. Kolom kecamatan diisi dengan Spatial Join di ArcGIS Pro.

<br>

## 📸 Tangkapan Layar

### Peta interaktif
Marker per kategori, sidebar pencarian, layer batas kecamatan, koordinat kursor, dan minimap.

[![Peta interaktif](assets/img/peta.png)](assets/img/peta.png)

### Popup informasi wisata
Info lengkap satu tempat, dengan tombol rute ke Google Maps.

[![Popup wisata](assets/img/popup.png)](assets/img/popup.png)

### Layer WMS di GeoServer
Batas kecamatan Badung yang dipublikasikan sebagai WMS dan dipanggil lewat Leaflet.

[![Layer WMS](assets/img/geoserver.png)](assets/img/geoserver.png)

<details>
<summary><b>Beranda (klik untuk membuka)</b></summary>
<br>

<table>
  <tr>
    <td><img src="assets/img/landing.png" alt="Beranda 1"></td>
    <td><img src="assets/img/landing2.png" alt="Beranda 2"></td>
  </tr>
  <tr>
    <td><img src="assets/img/landing3.png" alt="Beranda 3"></td>
    <td><img src="assets/img/landing4.png" alt="Beranda 4"></td>
  </tr>
  <tr>
    <td colspan="2"><img src="assets/img/landing5.png" alt="Beranda 5"></td>
  </tr>
</table>

</details>

<details>
<summary><b>Tabel data (klik untuk membuka)</b></summary>
<br>

<table>
  <tr>
    <td><img src="assets/img/tabel_awal.png" alt="Tabel bagian atas"></td>
    <td><img src="assets/img/tabel_akhir.png" alt="Tabel bagian bawah"></td>
  </tr>
</table>

</details>

<br>

## ▶️ Cara Menjalankan

1. Nyalakan **Apache** dan **MySQL** di XAMPP, lalu salin folder ini ke `C:\xampp\htdocs\`.
2. Di phpMyAdmin, buat database `webgis_pariwisata`, lalu impor `database/webgis_pariwisata.sql`.
3. Jalankan **GeoServer** (`http://localhost:8080/geoserver`), lalu:
   - buat workspace `pariwisata`
   - tambahkan store shapefile dari `data/batas_kecamatan_badung.shp`
   - publikasikan layer `batas_kecamatan_badung` dengan SRS `EPSG:4326`
4. Sesuaikan `koneksi.php` bila user atau password MySQL berbeda.
5. Buka `http://localhost/pariwisata_badung/`.

<br>

## 📁 Struktur Folder

```text
pariwisata_badung/
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── img/                  tangkapan layar
├── data/                     shapefile batas kecamatan
├── database/
│   └── webgis_pariwisata.sql
├── data.php                  data MySQL menjadi GeoJSON
├── koneksi.php               koneksi database
├── index.html
├── peta.html
├── tabel.php
└── README.md
```

<br>

---

<div align="center">

**Dewi Ajeng Khoerun Nisa** · 25/567670/SV/27227<br>
Sarjana Terapan Sistem Informasi Geografis, Sekolah Vokasi, Universitas Gadjah Mada<br>
Pemrograman Geospasial: Web · TA 2026/2027

</div>