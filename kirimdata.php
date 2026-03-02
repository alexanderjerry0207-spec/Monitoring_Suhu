<?php
include "../config/koneksi.php";

if(isset($_POST['suhu']) && isset($_POST['status']) 
   && isset($_POST['batas_min']) && isset($_POST['batas_max'])) {

    $suhu = $_POST['suhu'];
    $status = $_POST['status'];
    $batas_min = $_POST['batas_min'];
    $batas_max = $_POST['batas_max'];

    $query = "UPDATE status_suhu 
              SET suhu='$suhu',
                  status='$status',
                  batas_min='$batas_min',
                  batas_max='$batas_max',
                  device_update=NOW()
              WHERE id=1";

    mysqli_query($conn, $query);

    echo "Data diperbarui";
} else {
    echo "Data tidak lengkap";
}
?>