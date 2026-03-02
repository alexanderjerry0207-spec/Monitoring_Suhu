<?php
// =======================================
// index.php - Monitoring Suhu Ruangan
// =======================================

include "config/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM status_suhu WHERE id=1");
$data  = mysqli_fetch_assoc($query);

if (!$data) die("Data tidak ditemukan!");

$suhu       = $data['suhu'];
$batas_min  = $data['batas_min'];
$batas_max  = $data['batas_max'];
$status     = $data['status'];
$update     = strtotime($data['updated_at']);

$selisih = time() - $update;
$koneksi_status = ($selisih <= 10) ? "ONLINE" : "OFFLINE";

if ($status == "Normal") $warna = "#28a745";       // hijau
elseif ($status == "Terlalu Panas") $warna = "#dc3545"; // merah
else $warna = "#007bff";                          // biru

$persen = ($suhu / $batas_max) * 100;
if ($persen > 100) $persen = 100;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="refresh" content="5">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monitoring Suhu Ruangan</title>

<style>
/* ===== BODY & BACKGROUND ===== */
body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background-image: url('/monitoring_suhu/assets/gambar1.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    position: relative;
}

/* Overlay gelap */
body::before {
    content: "";
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.5);
    z-index: -1;
}

/* ===== CONTAINER ===== */
.container {
    width: 100%;
    max-width: 700px;
    margin: 20px;
}

/* ===== CARD GLASSMORPHISM ===== */
.card {
    background: rgba(0, 123, 255, 0.2);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    padding: 35px 30px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
    text-align: center;
}

/* ===== HEADINGS ===== */
h1 {
    font-size: 28px;
    margin-bottom: 25px;
}

/* ===== INFO TEXT ===== */
.info {
    font-size: 18px;
    margin: 12px 0;
}

.status {
    font-weight: bold;
    font-size: 20px;
}

.online {
    color: #28a745;
    font-weight: bold;
}

.offline {
    color: #dc3545;
    font-weight: bold;
}

/* ===== PROGRESS BAR ===== */
.progress {
    width: 100%;
    background: rgba(255,255,255,0.2);
    border-radius: 25px;
    overflow: hidden;
    margin: 15px 0 25px 0;
}

.progress-bar {
    height: 28px;
    text-align: center;
    line-height: 28px;
    font-weight: bold;
    color: white;
    border-radius: 25px;
    transition: width 0.5s ease-in-out;
}

/* ===== TABLE (optional) ===== */
table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(0,123,255,0.15);
    color: white;
    backdrop-filter: blur(8px);
    border-radius: 12px;
    overflow: hidden;
    margin: 25px 0;
}

th, td {
    padding: 12px;
    border: 1px solid rgba(255,255,255,0.2);
}

th {
    background-color: rgba(0,123,255,0.6);
    font-weight: bold;
}

tr:hover {
    background-color: rgba(255,255,255,0.1);
    transition: 0.3s;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .card { padding: 25px 20px; }
    h1 { font-size: 24px; }
    .info { font-size: 16px; }
    .progress-bar { height: 24px; line-height: 24px; }
}
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>🌡 Monitoring Suhu Ruangan</h1>

        <div class="info">
            Suhu Saat Ini: <b><?php echo $suhu; ?> °C</b>
        </div>

        <div class="progress">
            <div class="progress-bar" style="width: <?php echo $persen; ?>%; background: <?php echo $warna; ?>;">
                <?php echo round($persen); ?>%
            </div>
        </div>

        <div class="info">Batas Minimum: <?php echo $batas_min; ?> °C</div>
        <div class="info">Batas Maximum: <?php echo $batas_max; ?> °C</div>
        <div class="info status" style="color: <?php echo $warna; ?>;">Status: <?php echo $status; ?></div>
        <div class="info">
            Koneksi Alat:
            <?php if($koneksi_status == "ONLINE"){ ?>
                <span class="online">ONLINE</span>
            <?php } else { ?>
                <span class="offline">OFFLINE</span>
            <?php } ?>
        </div>
        <div class="info">Update Terakhir: <?php echo date("d-m-Y H:i:s", $update); ?></div>
    </div>
</div>

</body>
</html>