<?php
include "koneksi.php"; // Sesuaikan dengan nama file koneksi database Anda

$keyword = $_POST['keyword'] ?? '';

$hasil = false;
if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
    $sql = "SELECT * FROM article 
            WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
            ORDER BY tanggal DESC";
    $stmt = $conn->prepare($sql);
    $search = "%" . $keyword . "%";
    $stmt->bind_param("ssss", $search, $search, $search, $search);
    $stmt->execute();
    $hasil = $stmt->get_result();
}

$no = 1;
if ($hasil && $hasil->num_rows > 0) {
    while ($row = $hasil->fetch_assoc()) {
        $idRow = (int) $row["id"];
?>
<tr>
    <td><?= $no++ ?></td>
    <td>
        <strong><?= htmlspecialchars($row["judul"]) ?></strong>
        <div class="stat-label">pada : <?= htmlspecialchars($row["tanggal"]) ?></div>
        <div class="stat-label">oleh : <?= htmlspecialchars($row["username"]) ?></div>
    </td>
    <td class="stat-label"><?= nl2br(htmlspecialchars($row["isi"])) ?></td>
    <td>
        <?php if (!empty($row["gambar"]) && file_exists("img/" . $row["gambar"])): ?>
            <img src="img/<?= htmlspecialchars($row["gambar"]) ?>" alt="Gambar Artikel" class="thumb-img">
        <?php else: ?>
            <span class="stat-label">-</span>
        <?php endif; ?>
    </td>
    <td>
        <div class="action-btns">
            <button type="button" class="btn-secondary" onclick="openModal('modalEdit<?= $idRow ?>')">Edit</button>
            <button type="button" class="btn-danger" onclick="openModal('modalHapus<?= $idRow ?>')">Hapus</button>
        </div>
    </td>
</tr>

<!-- Modal Edit -->
<div class="modal-backdrop" id="modalEdit<?= $idRow ?>">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Edit Article</h3>
            <button type="button" class="btn-secondary" onclick="closeModal('modalEdit<?= $idRow ?>')">&times;</button>
        </div>
        <form method="post" action="" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $idRow ?>">
            <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($row["gambar"]) ?>">
            <div class="form-group">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($row["judul"]) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Isi</label>
                <textarea name="isi" rows="4" class="form-control" required><?= htmlspecialchars($row["isi"]) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Ganti Gambar</label>
                <input type="file" name="gambar" class="form-control">
            </div>
            <?php if (!empty($row["gambar"]) && file_exists("img/" . $row["gambar"])): ?>
            <div class="form-group">
                <label class="form-label">Gambar Lama</label>
                <img src="img/<?= htmlspecialchars($row["gambar"]) ?>" alt="Gambar Lama" class="thumb-img">
            </div>
            <?php endif; ?>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEdit<?= $idRow ?>')">Batal</button>
                <button type="submit" name="simpan" value="simpan" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal-backdrop" id="modalHapus<?= $idRow ?>">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Konfirmasi Hapus</h3>
            <button type="button" class="btn-secondary" onclick="closeModal('modalHapus<?= $idRow ?>')">&times;</button>
        </div>
        <form method="post" action="">
            <input type="hidden" name="id" value="<?= $idRow ?>">
            <input type="hidden" name="gambar" value="<?= htmlspecialchars($row["gambar"]) ?>">
            <p>Yakin akan menghapus artikel <strong><?= htmlspecialchars($row["judul"]) ?></strong>?</p>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalHapus<?= $idRow ?>')">Batal</button>
                <button type="submit" name="hapus" value="hapus" class="btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>
<?php
    }
} else {
?>
<tr>
    <td colspan="5" style="text-align: center; padding: 1.5rem;" class="stat-label">Data artikel tidak ditemukan.</td>
</tr>
<?php
}
if (isset($stmt)) {
    $stmt->close();
}
?>