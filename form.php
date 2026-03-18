<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="css/style.css">
</head>
  <body class="login-page">

    <div class="login-container">
        <h2>Pendaftaran</h2>

        <form action="proses.php" method="POST">
        <label for="name">Nama:</label>
        <input id="name" type="text" name="name" placeholder="Nama Lengkap" required><br>

        <label for="email">Email:</label>
        <input id="email" type="email" name="email" placeholder="Email" required><br>

        <label for="telp">No. Telepon:</label>
        <input id="telp" type="tel" name="telp" placeholder="No. Telepon" required><br>

        <label for="area">Luas Lahan (m²):</label>
        <input id="area" type="number" name="area" placeholder="m²" required><br>

        <label for="sistem">Sistem Hidroponik:</label>
        <select id="sistem" name="sistem" required>
            <option value="NFT">NFT - Nutrient Film Technique (Saran: 15-25 m²) </option>
            <option value="DWC">DWC - Deep Water Culture (Saran: 8-15 m²)</option>
            <option value="Aeroponik">Aeroponik (Saran: >25 m²)</option>
            <option value="Wick">Wick/Sumbu (Saran: 1-8 m²)</option>
        </select><br>

        <label>Jenis Layanan:</label>
        <div class="radio-group">
            <label for="layanan-sekali"><input id="layanan-sekali" type="radio" name="layanan" value="sekali">Sekali pasang</label>
            <label for="layanan-bulanan"><input id="layanan-bulanan" type="radio" name="layanan" value="bulanan">Paket bulanan (diskon 5%)</label>
            <label for="layanan-tahunan"><input id="layanan-tahunan" type="radio" name="layanan" value="tahunan">Paket tahunan (diskon 25%)</label>
        </div><br>
        <label for="checkbox">
            <input id="checkbox" type="checkbox" name="checkbox" required> Data sudah terisi dengan benar</label><br>

        <button id="submit" type="submit">Kirim</button>
        <button id="reset" type="reset">Reset</button>
</form>
</div>
</body>
</html>