<?php
if (isset($_POST["submit"])) {
    $targetDirectory = "uploads/"; // Direktori tujuan untuk menyimpan file
    $targetFile = $targetDirectory . basename($_FILES["fileToUpload"]["name"]);
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $allowedExtensions = array("jpg", "jpeg", "png", "gif");

    $maxFileSize = 5 * 1024 * 1024;

    if (in_array($fileType, $allowedExtensions) && $_FILES["fileToUpload"]["size"] <= $maxFileSize) {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
            echo "File berhasil diunggah.<br>";

            // ---- Membuat thumbnail: lebar 200, tinggi otomatis (proporsional)
            list($lebarAsli, $tinggiAsli) = getimagesize($targetFile);
            $lebarThumb = 200;
            $tinggiThumb = (int) round($tinggiAsli * $lebarThumb / $lebarAsli);

            switch ($fileType) {
                case "jpg":
                case "jpeg":
                    $sumber = imagecreatefromjpeg($targetFile);
                    break;
                case "png":
                    $sumber = imagecreatefrompng($targetFile);
                    break;
                case "gif":
                    $sumber = imagecreatefromgif($targetFile);
                    break;
            }

            $thumb = imagecreatetruecolor($lebarThumb, $tinggiThumb);
            imagecopyresampled($thumb, $sumber, 0, 0, 0, 0,
                $lebarThumb, $tinggiThumb, $lebarAsli, $tinggiAsli);

            $thumbFile = $targetDirectory . "thumb_" . basename($targetFile);
            switch ($fileType) {
                case "jpg":
                case "jpeg":
                    imagejpeg($thumb, $thumbFile);
                    break;
                case "png":
                    imagepng($thumb, $thumbFile);
                    break;
                case "gif":
                    imagegif($thumb, $thumbFile);
                    break;
            }

            echo "Thumbnail dibuat ($lebarThumb x $tinggiThumb):<br>";
            echo "<img src='" . $thumbFile . "'>";
        } else {
            echo "Gagal mengunggah file.";
        }
    } else {
        echo "File tidak valid atau melebihi ukuran maksimum yang diizinkan.";
    }
}
