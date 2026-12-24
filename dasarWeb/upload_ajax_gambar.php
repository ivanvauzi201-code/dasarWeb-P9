<?php
$targetDirectory = "uploads/";
$allowedExtensions = array("jpg", "jpeg", "png", "gif");
$maxSize = 2097152; // 2 MB

if (!file_exists($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

if (isset($_FILES['files']) && $_FILES['files']['name'][0] != "") {
    $total = count($_FILES['files']['name']);

    for ($i = 0; $i < $total; $i++) {
        $name = basename($_FILES['files']['name'][$i]);
        $size = $_FILES['files']['size'][$i];
        $tmp  = $_FILES['files']['tmp_name'][$i];
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions)) {
            echo "$name: ekstensi harus jpg, jpeg, png, atau gif.<br>";
        } elseif ($size > $maxSize) {
            echo "$name: ukuran tidak boleh lebih dari 2 MB.<br>";
        } elseif (move_uploaded_file($tmp, $targetDirectory . $name)) {
            echo "$name berhasil diunggah.<br>";
        } else {
            echo "$name gagal diunggah.<br>";
        }
    }
} else {
    echo "Tidak ada file yang diunggah.";
}
