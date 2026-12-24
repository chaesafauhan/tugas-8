<?php
function upload_foto($file) {
    $target_dir = "img/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $nama_asli = basename($file["name"]);
    $ext = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
    $allowed = ["jpg", "jpeg", "png", "gif", "webp"];

    if (!in_array($ext, $allowed, true)) {
        return ["status" => false, "message" => "Format gambar harus JPG, JPEG, PNG, GIF, atau WEBP."];
    }

    if ($file["size"] > 2 * 1024 * 1024) {
        return ["status" => false, "message" => "Ukuran gambar maksimal 2 MB."];
    }

    $nama_baru = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $nama_asli);
    $target_file = $target_dir . $nama_baru;

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ["status" => true, "message" => $nama_baru];
    }

    return ["status" => false, "message" => "Gagal mengupload gambar."];
}
?>