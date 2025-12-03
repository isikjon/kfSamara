import ftplib
import os

ftp = ftplib.FTP()
ftp.connect('89.108.115.235', 21)
ftp.login('malenkisvetok', 'MW0569#')
ftp.encoding = 'utf-8'

# Основные файлы PWA
files = [
    ('manifest.json', '/manifest.json'),
    ('service-worker.js', '/service-worker.js'),
    ('offline.html', '/offline.html'),
    ('includes/view/css/pwa.css', '/includes/view/css/pwa.css'),
    ('includes/view/js/pwa.js', '/includes/view/js/pwa.js'),
    ('includes/view/componets/_styles_scripts.html', '/includes/view/componets/_styles_scripts.html'),
]

# PWA Analytics файлы
pwa_analytics_files = [
    ('pwa-analytics/.htaccess', '/pwa-analytics/.htaccess'),
    ('pwa-analytics/index.php', '/pwa-analytics/index.php'),
    ('pwa-analytics/install.sql', '/pwa-analytics/install.sql'),
    ('pwa-analytics/views/login.php', '/pwa-analytics/views/login.php'),
    ('pwa-analytics/views/dashboard.php', '/pwa-analytics/views/dashboard.php'),
]

root = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

# Загружаем основные файлы
for local, remote in files:
    path = os.path.join(root, local)
    if os.path.exists(path):
        with open(path, 'rb') as f:
            ftp.storbinary(f'STOR {remote}', f)
        print(f"+ {remote}")

# Загружаем PWA изображения
pwa_dir = os.path.join(root, 'includes/view/images/pwa')
if os.path.exists(pwa_dir):
    try:
        ftp.mkd('/includes/view/images/pwa')
    except:
        pass
    for f in os.listdir(pwa_dir):
        with open(os.path.join(pwa_dir, f), 'rb') as file:
            ftp.storbinary(f'STOR /includes/view/images/pwa/{f}', file)
        print(f"+ /includes/view/images/pwa/{f}")

# Создаём директории для PWA Analytics
print("\n--- PWA Analytics ---")
for dir_path in ['/pwa-analytics', '/pwa-analytics/views']:
    try:
        ftp.mkd(dir_path)
        print(f"[DIR] {dir_path}")
    except ftplib.error_perm:
        pass  # Директория уже существует

# Загружаем файлы PWA Analytics
for local, remote in pwa_analytics_files:
    path = os.path.join(root, local)
    if os.path.exists(path):
        with open(path, 'rb') as f:
            ftp.storbinary(f'STOR {remote}', f)
        print(f"+ {remote}")
    else:
        print(f"! NOT FOUND: {local}")

ftp.quit()
print("\n✓ Deploy completed!")
