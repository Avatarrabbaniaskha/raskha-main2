from PIL import Image
import os

# Path ke folder gambar
image_folder = r"c:\xampp\htdocs\raskha-main (2)\raskha-main\raskha-main\public\css"

# Gambar yang perlu diperbaiki
images_to_fix = ["tas1.jpeg", "tas7.jpeg", "tas8.jpeg"]

for filename in images_to_fix:
    image_path = os.path.join(image_folder, filename)
    
    if os.path.exists(image_path):
        # Buka gambar
        img = Image.open(image_path)
        
        # Konversi ke RGBA untuk handle transparency
        img = img.convert("RGBA")
        
        # Ambil data pixel
        data = img.getdata()
        
        # List baru untuk pixel yang dimodifikasi
        new_data = []
        
        # Loop melalui setiap pixel
        for item in data:
            # Cek jika pixel adalah abu-abu (grayscale dalam range tertentu)
            # Gray pixels memiliki R ≈ G ≈ B
            r, g, b = item[0], item[1], item[2]
            
            # Jika warna mendekati abu-abu (bedanya kecil) dan tidak terlalu gelap
            if abs(r - g) < 20 and abs(g - b) < 20 and abs(r - b) < 20:
                # Jika lebih terang dari 150, ubah ke putih
                if r > 120:
                    new_data.append((255, 255, 255, 255))
                else:
                    new_data.append(item)
            else:
                new_data.append(item)
        
        # Update image dengan pixel baru
        img.putdata(new_data)
        
        # Convert kembali ke RGB (remove alpha channel)
        img = img.convert("RGB")
        
        # Save gambar
        img.save(image_path, "JPEG", quality=95)
        print(f"✓ Diperbaiki: {filename}")
    else:
        print(f"✗ File tidak ditemukan: {filename}")

print("\nSelesai! Semua gambar sudah diperbaiki.")
