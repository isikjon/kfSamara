from PIL import Image
import os

source = Image.open("../kf.png").convert('RGBA')
output_dir = "../includes/view/images/pwa"
os.makedirs(output_dir, exist_ok=True)

sizes = [72, 96, 128, 144, 152, 192, 384, 512]
for size in sizes:
    img = source.resize((size, size), Image.Resampling.LANCZOS)
    img.save(f"{output_dir}/icon-{size}x{size}.png", "PNG")
    print(f"icon-{size}x{size}.png")

source.resize((72, 72), Image.Resampling.LANCZOS).save(f"{output_dir}/badge-72x72.png", "PNG")

splashes = [(640, 1136), (750, 1334), (1242, 2208), (1125, 2436), (1536, 2048)]
for w, h in splashes:
    splash = Image.new('RGBA', (w, h), (245, 233, 31, 255))
    logo = source.resize((int(w * 0.3), int(w * 0.3)), Image.Resampling.LANCZOS)
    splash.paste(logo, ((w - logo.width) // 2, (h - logo.height) // 2), logo)
    splash.save(f"{output_dir}/splash-{w}x{h}.png", "PNG")
    print(f"splash-{w}x{h}.png")

wide = Image.new('RGBA', (1280, 720), (245, 233, 31, 255))
logo = source.resize((200, 200), Image.Resampling.LANCZOS)
wide.paste(logo, (540, 260), logo)
wide.save(f"{output_dir}/screenshot-wide.png", "PNG")

narrow = Image.new('RGBA', (720, 1280), (245, 233, 31, 255))
narrow.paste(logo, (260, 540), logo)
narrow.save(f"{output_dir}/screenshot-narrow.png", "PNG")

for name in ['rolls', 'burgers', 'shashlik']:
    source.resize((96, 96), Image.Resampling.LANCZOS).save(f"{output_dir}/shortcut-{name}.png", "PNG")

print("Done!")

