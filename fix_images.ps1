[System.Reflection.Assembly]::LoadWithPartialName("System.Drawing") | Out-Null

function Remove-GrayBackground {
    param(
        [string]$ImagePath
    )
    
    try {
        # Load gambar
        $image = [System.Drawing.Image]::FromFile($ImagePath)
        $bitmap = New-Object System.Drawing.Bitmap($image)
        
        # Loop melalui setiap pixel
        for ($y = 0; $y -lt $bitmap.Height; $y++) {
            for ($x = 0; $x -lt $bitmap.Width; $x++) {
                $pixel = $bitmap.GetPixel($x, $y)
                $r = $pixel.R
                $g = $pixel.G
                $b = $pixel.B
                
                # Cek jika pixel adalah abu-abu (bedanya R,G,B kecil) dan terang
                if ([Math]::Abs($r - $g) -lt 20 -and [Math]::Abs($g - $b) -lt 20 -and [Math]::Abs($r - $b) -lt 20) {
                    # Jika lebih terang dari 120, ubah ke putih
                    if ($r -gt 120) {
                        $newPixel = [System.Drawing.Color]::White
                        $bitmap.SetPixel($x, $y, $newPixel)
                    }
                }
            }
        }
        
        # Save gambar
        $bitmap.Save($ImagePath, [System.Drawing.Imaging.ImageFormat]::Jpeg)
        $bitmap.Dispose()
        $image.Dispose()
        
        return $true
    }
    catch {
        Write-Host "Error: $_"
        return $false
    }
}

# Path ke folder gambar
$imageFolder = "c:\xampp\htdocs\raskha-main (2)\raskha-main\raskha-main\public\css"

# Gambar yang perlu diperbaiki
$imagesToFix = "tas1.jpeg", "tas7.jpeg", "tas8.jpeg"

foreach ($filename in $imagesToFix) {
    $imagePath = Join-Path $imageFolder $filename
    
    if (Test-Path $imagePath) {
        if (Remove-GrayBackground $imagePath) {
            Write-Host "✓ Diperbaiki: $filename"
        }
    } else {
        Write-Host "✗ File tidak ditemukan: $filename"
    }
}

Write-Host ""
Write-Host "Selesai! Semua gambar sudah diperbaiki."
