<?php
include "upload_foto.php";

if (isset($_POST['simpan'])) {
    $judul    = $_POST['judul'] ?? "";
    $isi      = $_POST['isi'] ?? "";
    $tanggal  = date("Y-m-d H:i:s");
    $username = $_SESSION['username'] ?? "admin";
    $gambar   = "";

    $nama_gambar = $_FILES['gambar']['name'] ?? "";
    if ($nama_gambar !== "") {
        $cek_upload = upload_foto($_FILES["gambar"]);
        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
        } else {
            echo "<script>
                alert('" . addslashes($cek_upload['message']) . "');
                document.location='admin.php?page=article';
            </script>";
            exit;
        }
    }

    if (isset($_POST['id']) && $_POST['id'] !== "") {
        $id = (int) $_POST['id'];
        if ($nama_gambar === "") {
            $gambar = $_POST['gambar_lama'] ?? "";
        } elseif (!empty($_POST['gambar_lama']) && file_exists("img/" . $_POST['gambar_lama'])) {
            unlink("img/" . $_POST['gambar_lama']);
        }

        $stmt = $conn->prepare("UPDATE article SET judul=?, isi=?, gambar=?, tanggal=?, username=? WHERE id=?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $conn->prepare("INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
        $stmt->close();
    }

    echo "<script>
        alert('" . ($simpan ? "Simpan data sukses" : "Simpan data gagal") . "');
        document.location='admin.php?page=article';
    </script>";
    exit;
}

if (isset($_POST['hapus'])) {
    $id     = (int) ($_POST['id'] ?? 0);
    $gambar = $_POST['gambar'] ?? "";

    if ($gambar !== "" && file_exists("img/" . $gambar)) {
        unlink("img/" . $gambar);
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();
    $stmt->close();

    echo "<script>
        alert('" . ($hapus ? "Hapus data sukses" : "Hapus data gagal") . "');
        document.location='admin.php?page=article';
    </script>";
    exit;
}

$hasil = false;
try {
    if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
        $hasil = $conn->query("SELECT * FROM article ORDER BY tanggal DESC");
    }
} catch (mysqli_sql_exception $e) {
    $hasil = false;
}
?>

<!-- Bagian Atas: Tombol Tambah (Kiri) & Input Search (Kanan) -->
<div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap;">
    <button type="button" class="btn-primary" onclick="openModal('modalTambah')">
        <i class="bi bi-plus-lg"></i> Tambah Article
    </button>

    <div style="width: 100%; max-width: 280px;">
        <input type="text" id="search" class="form-control" placeholder="Cari artikel (judul, isi, user)..." autocomplete="off">
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th style="width: 25%;">Judul</th>
                    <th style="width: 42%;">Isi</th>
                    <th style="width: 130px;">Gambar</th>
                    <th style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="result">
                <?php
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
                    <td colspan="5" style="text-align: center; padding: 1.5rem;" class="stat-label">Belum ada data artikel.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal-backdrop" id="modalTambah">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Tambah Article</h3>
            <button type="button" class="btn-secondary" onclick="closeModal('modalTambah')">&times;</button>
        </div>
        <form method="post" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" placeholder="Tuliskan Judul Artikel" required>
            </div>
            <div class="form-group">
                <label class="form-label">Isi</label>
                <textarea name="isi" rows="4" class="form-control" placeholder="Tuliskan Isi Artikel" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Gambar</label>
                <input type="file" name="gambar" class="form-control">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalTambah')">Batal</button>
                <button type="submit" name="simpan" value="simpan" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Load jQuery (Hapus baris ini jika di admin.php sudah memuat jQuery) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function() {
    $("#search").on("keyup", function() {
        var keyword = $(this).val();
        $.ajax({
            url: "article_search.php",
            type: "POST",
            data: { keyword: keyword },
            success: function(data) {
                $("#result").html(data);
            }
        });
    });
});
</script>