
from PIL import Image
from pathlib import Path

# Lokasi file animasi awal
source = Path("public/img/card-bg/close-to-you-ribbon-draw.webp")

# Lokasi hasil animasi
output = Path("public/img/card-bg/close-to-you-ribbon-once.webp")

with Image.open(source) as image:
    frames = []
    durations = []

    # Ambil seluruh frame animasi
    for index in range(image.n_frames):
        image.seek(index)

        frames.append(image.convert("RGBA").copy())
        durations.append(image.info.get("duration", 100))

    # Simpan kembali sebagai WebP tanpa infinite looping
    frames[0].save(
        output,
        format="WEBP",
        save_all=True,
        append_images=frames[1:],
        duration=durations,
        loop=1,
        lossless=True,
        method=6
    )

print(f"Berhasil membuat animasi: {output}")
