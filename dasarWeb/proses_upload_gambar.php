<?php
$targetDirectory = "uploads/";
$allowedExtensions = array("jpg", "jpeg", "png", "gif");

if (!file_exists($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

if ($_FILES['files']['name'][0]) {
    $totalFiles = count($_FILES['files']['name']);

    for ($i = 0; $i < $totalFiles; $i++) {
        $fileName = basename($_FILES['files']['name'][$i]);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $targetFile = $targetDirectory . $fileName;

        if (!in_array($ext, $allowedExtensions)) {
            echo "File $fileName bukan gambar (hanya jpg, jpeg, png, gif).<br>";
            continue;
        }

        if (move_uploaded_file($_FILES['files']['tmp_name'][$i], $targetFile)) {
            echo "Gambar $fileName berhasil diunggah.<br>";
        } else {
            echo "Gagal mengunggah gambar $fileName.<br>";
        }
    }
} else {
    echo "Tidak ada file yang diunggah.";
}
