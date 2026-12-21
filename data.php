<?php

// menjalankan SELECT dan mengubah hasilnya menjadi GeoJSON,
// yaitu format yang langsung dipahami Leaflet.

include "koneksi.php";
header("Content-Type: application/json; charset=utf-8");

$result = mysqli_query($conn, "SELECT * FROM wisata");
$features = [];

while ($r = mysqli_fetch_assoc($result)) {
    $features[] = [
        "type" => "Feature",
        "geometry" => [
            "type" => "Point",
            "coordinates" => [(float)$r["lon"], (float)$r["lat"]]
        ],
        "properties" => [
            "id"          => $r["id"],
            "nama"        => $r["nama"],
            "kategori"    => $r["kategori"],
            "kecamatan"   => $r["kecamatan"],
            "jam_buka"    => $r["jam_buka"],
            "telepon"     => $r["telepon"],
            "website"     => $r["website"],
            "deskripsi"   => $r["deskripsi"],
            "harga_tiket" => $r["harga_tiket"]
        ]
    ];
}

echo json_encode(["type" => "FeatureCollection", "features" => $features]);