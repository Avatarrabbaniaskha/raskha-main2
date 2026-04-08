[System.Reflection.Assembly]::LoadWithPartialName("System.Drawing") | Out-Null

function Remove-GrayBackground {
    param([string]$ImagePath)
    
    try {
        $image = [System.Drawing.Image]::FromFile($ImagePath)
        $bitmap = New-Object System.Drawing.Bitmap($image)
        
        for ($y = 0; $y -lt $bitmap.Height; $y++) {
            for ($x = 0; $x -lt $bitmap.Width; $x++) {
                $pixel = $bitmap.GetPixel($x, $y)
                $r = $pixel.R
                $g = $pixel.G
                $b = $pixel.B
                
                if ([Math]::Abs($r - $g) -lt 20 -and [Math]::Abs($g - $b) -lt 20 -and [Math]::Abs($r - $b) -lt 20) {
                    if ($r -gt 120) {
                        $newPixel = [System.Drawing.Color]::White
                        $bitmap.SetPixel($x, $y, $newPixel)
                    }
                }
            }
        }
        
        $tempPath = $ImagePath + ".temp.jpg"
        $bitmap.Save($tempPath, [System.Drawing.Imaging.ImageFormat]::Jpeg)
        $bitmap.Dispose()
        $image.Dispose()
        
        Remove-Item $ImagePath -Force
        Rename-Item $tempPath $ImagePath
        
        return $true
    } catch {
        Write-Host "Error: $_"
        return $false
    }
}

$imageFolder = "c:\xampp\htdocs\raskha-main (2)\raskha-main\raskha-main\public\css"
$imagesToFix = "tas1.jpeg", "tas7.jpeg", "tas8.jpeg"

foreach ($filename in $imagesToFix) {
    $imagePath = Join-Path $imageFolder $filename
    
    if (Test-Path $imagePath) {
        if (Remove-GrayBackground $imagePath) {
            Write-Host "Fixed: $filename"
        }
    } else {
        Write-Host "Not found: $filename"
    }
}

Write-Host "Done!"
