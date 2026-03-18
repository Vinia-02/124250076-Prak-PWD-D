<!DOCTYPE html>
<html>
<head>
    <title>Proses Konsultasi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">

<?php
// ambil data
$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$telp = $_POST["telp"] ?? "";
$area = $_POST["area"] ?? 0;
$sistem = $_POST["sistem"] ?? "";
$layanan = $_POST["layanan"] ?? "";

// biaya pemasangan
$biaya_sistem = [
    "Wick" => 40000,
    "DWC" => 60000,
    "NFT" => 75000,
    "Aeroponik" => 100000
];

$harga_per_m2 = $biaya_sistem[$sistem] ?? 0;
$total_instalasi = $area * $harga_per_m2;

$biaya_bulanan_sistem = [
    "Wick" => 100000,
    "DWC" => 200000,
    "NFT" => 300000,
    "Aeroponik" => 500000
];

$biaya_per_bulan = $biaya_bulanan_sistem[$sistem] ?? 0;

// hitung diskon dan total bayar
if($layanan == "bulanan"){
    $diskon = 0.05 * $biaya_per_bulan;
    $total_setelah_diskon = $total_instalasi + ($biaya_per_bulan - $diskon);
    $keterangan_layanan = "Paket bulanan (diskon 5% / bulan)";
}
else if($layanan == "tahunan"){
    $total_layanan = $biaya_per_bulan * 12;
    $diskon = 0.25 * $total_layanan;
    $total_setelah_diskon = $total_instalasi + ($total_layanan - $diskon);
    $keterangan_layanan = "Paket tahunan (diskon 25%)";
}
else{
    $diskon = 0;
    $total_setelah_diskon = $total_instalasi;
    $keterangan_layanan = "Sekali pasang";
}

if($area < 8){
    $rekomendasi = "Wick";
    $kategori = "Lahan sangat kecil";
}
else if($area <= 15){
    $rekomendasi = "DWC";
    $kategori = "Lahan kecil";
}
else if($area <= 25){
    $rekomendasi = "NFT";
    $kategori = "Lahan sedang";
}
else{
    $rekomendasi = "Aeroponik";
    $kategori = "Lahan besar";
}

// jenis tanaman
$sayur = ["Selada","Pakcoy","Bayam","Kangkung"];
$buah = ["Tomat","Strawberry","Cabai"];
$herbal = ["Mint","Basil","Seledri"];

// jumlah tanaman
$tanaman_bulanan = $area * 7;
$tanaman_tahunan = $tanaman_bulanan * 12;

// pendapatan
$komposisi = [
    "Sayur" => 2,
    "Buah" => 3,
    "Herbal" => 2
];

$harga = [
    "Sayur" => 10000,
    "Buah" => 25000,
    "Herbal" => 15000
];

$total_pendapatan = 0;
$hasil = [];

foreach($komposisi as $jenis => $jumlah){
    $jumlah_tanaman = $area * $jumlah;
    $pendapatan = $jumlah_tanaman * $harga[$jenis];

    $hasil[$jenis] = [
        "jumlah" => $jumlah_tanaman,
        "pendapatan" => $pendapatan
    ];

    $total_pendapatan += $pendapatan;
}
$pendapatan_bulanan = $total_pendapatan;
$pendapatan_tahunan = $pendapatan_bulanan * 12;

if($layanan == "bulanan"){
    $biaya_layanan_tahun = ($biaya_per_bulan * 0.95) * 12;
}
else if($layanan == "tahunan"){
    $biaya_layanan_tahun = ($biaya_per_bulan * 12) * 0.75;
}
else{
    $biaya_layanan_tahun = $biaya_per_bulan * 12;
}

$profit_bulanan = $pendapatan_bulanan - ($biaya_per_bulan * 0.95);
$profit_tahunan = $pendapatan_tahunan - ($total_instalasi + $biaya_layanan_tahun);
?>

<h1>Hasil Konsultasi Hidroponik</h1>

<h2>Data Pendaftar</h2>
<p>Nama: <?= $name ?></p>
<p>Email: <?= $email ?></p>
<p>No Telepon: <?= $telp ?></p>
<p>Luas Lahan: <?= $area ?> m²</p>
<p>Sistem: <?= $sistem ?></p>
<p>Layanan: <?= $keterangan_layanan ?></p>

<hr>

<h2>Analisis Lahan</h2>
<p>Kategori: <?= $kategori ?></p>
<p>Rekomendasi: <b><?= $rekomendasi ?></b></p>

<hr>

<h2>Estimasi Biaya</h2>
<p>Biaya instalasi: Rp <?= number_format($total_instalasi,0,',','.') ?></p>
<p>Biaya per bulan: Rp <?= number_format($biaya_per_bulan,0,',','.') ?></p>
<p>Diskon: Rp <?= number_format($diskon,0,',','.') ?></p>

<p><b>Total bayar: Rp <?= number_format($total_setelah_diskon,0,',','.') ?></b></p>

<hr>

<h2>Simulasi Panen</h2>
<p>Per bulan: <?= $tanaman_bulanan ?> tanaman</p>
<p>Per tahun: <?= $tanaman_tahunan ?> tanaman</p>

<hr>

<?php foreach($hasil as $jenis => $data){ ?>
<p>
<?= $jenis ?>: <?= $data["jumlah"] ?> tanaman <br>
Pendapatan/bulan: Rp <?= number_format($data["pendapatan"],0,',','.') ?>
</p>
<?php } ?>

<hr>

<h2>Total Pendapatan</h2>
<p>Per bulan: Rp <?= number_format($pendapatan_bulanan,0,',','.') ?></p>
<p>Per tahun: Rp <?= number_format($pendapatan_tahunan,0,',','.') ?></p>

<hr>

<h2>Keuntungan</h2>
<p>Per bulan: Rp <?= number_format($profit_bulanan,0,',','.') ?></p>
<p>Per tahun: Rp <?= number_format($profit_tahunan,0,',','.') ?></p>
<p><i>*Perhitungan sudah memperhitungkan diskon sesuai jenis layanan</i></p>
<br>

<a href="landing.php" class="btn">Selesai</a>

</div>
</body>
</html>