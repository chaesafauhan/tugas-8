<?php
$jumlah_article = 0;

try {
    if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
        $hasil1 = $conn->query("SELECT id FROM article");
        if ($hasil1) {
            $jumlah_article = $hasil1->num_rows;
        }
    }
} catch (mysqli_sql_exception $e) {
    $jumlah_article = 0;
}
?>
<div class="grid-stats">
    <div class="card">
        <div class="stat-top">
            <div>
                <div class="stat-label">Total Konten</div>
                <h2 class="stat-title"><i class="bi bi-newspaper"></i> Article</h2>
            </div>
            <div class="stat-num"><?= (int) $jumlah_article ?></div>
        </div>
    </div>

    <div class="card">
        <div class="stat-top">
            <div>
                <div class="stat-label">Koleksi Foto</div>
                <h2 class="stat-title"><i class="bi bi-camera"></i> Gallery</h2>
            </div>
            <div class="stat-num">3</div>
        </div>
    </div>
</div>