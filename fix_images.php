<?php

function removeGrayBackground($imagePath) {
    // Buka gambar
    $image = imagecreatefromjpeg($imagePath);
    if (!$image) {
        echo "Error membuka gambar: $imagePath\n";
        return false;
    }
    
    // Ambil dimensi gambar
    $width = imagesx($image);
    $height = imagesy($image);
    
    // Loop melalui setiap pixel
    for ($y = 0; $y < $height; $y++) {
        for ($x = 0; $x < $width; $x++) {
            // Ambil warna pixel
            $colorIndex = imagecolorat($image, $x, $y);
            $rgb = imagecolorsforindex($image, $colorIndex);
            
            // Ambil nilai RGB
            $r = $rgb['red'];
            $g = $rgb['green'];
            $b = $rgb['blue'];
            
            // Cek jika pixel adalah abu-abu (bedanya R,G,B kecil) dan terang
            if (abs($r - $g) < 20 && abs($g - $b) < 20 && abs($r - $b) < 20) {
                // Jika lebih terang dari 120, ubah ke putih
                if ($r > 120) {
                    $whiteColor = imagecolorallocate($image, 255, 255, 255);
                    imagesetpixel($image, $x, $y, $whiteColor);
                }
            }
        }
    }
    
    // Save gambar
    imagejpeg($image, $imagePath, 95);
    imagedestroy($image);
    
    return true;
}

// Path ke folder gambar
$imageFolder = __DIR__ . '/public/css';

// Gambar yang perlu diperbaiki
$imagesToFix = ['tas1.jpeg', 'tas7.jpeg', 'tas8.jpeg'];

foreach ($imagesToFix as $filename) {
    $imagePath = $imageFolder . '/' . $filename;
    
    if (file_exists($imagePath)) {
        if (removeGrayBackground($imagePath)) {
            echo "✓ Diperbaiki: $filename\n";
        }
    } else {
        echo "✗ File tidak ditemukan: $filename\n";
    }
}

echo "\nSelesai! Semua gambar sudah diperbaiki.\n";
?>
