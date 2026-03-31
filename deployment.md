# 📋 Panduan Deployment PermataPress (DEMO)
## aaPanel + Apache + PHP 8.4 + MySQL

> **Arsitektur:** Nuxt 4 (frontend SSR) + WordPress (headless CMS backend)

---

## ⚠️ Situasi Server

```
/www/wwwroot/
├── permatapress.co.id/              ← WEB LAMA (JANGAN DISENTUH!)
│   └── ... (website production lama masih aktif)
│
└── app.permatapress.co.id/          ← DEMO WEB BARU (deploy di sini)
    ├── frontend/                    ← Nuxt app (Node.js SSR)
    └── wp-backend/                  ← WordPress headless CMS
```

> **PENTING:** Web lama di `permatapress.co.id` masih berjalan.
> Semua deployment demo baru dilakukan di subdomain `app.permatapress.co.id`.
> Pastikan TIDAK mengubah apapun di folder `/www/wwwroot/permatapress.co.id/`.

---

## DNS: Tambahkan Subdomain

Sebelum mulai, tambahkan **A record** di DNS domain Anda:

| Type | Name | Value |
|------|------|-------|
| A | `app` | `IP_SERVER_ANDA` |

> Ini membuat `app.permatapress.co.id` mengarah ke server yang sama,
> tapi di-handle oleh virtual host terpisah dari web lama.

---

## Tahap 1: Persiapan Server di aaPanel

### 1.1 Install Software di aaPanel
Buka **aaPanel → App Store**, install:
- ✅ **Apache** (versi terbaru)
- ✅ **PHP 8.4** → aktifkan extensions: `mysqli`, `pdo_mysql`, `curl`, `gd`, `mbstring`, `xml`, `zip`, `intl`, `exif`, `fileinfo`, `imagick`
- ✅ **MySQL 8.0** (atau MariaDB 10.6+)
- ✅ **Node.js** (v20 LTS) → install via aaPanel App Store → Node.js Manager
- ✅ **PM2** → untuk menjalankan Nuxt SSR

### 1.2 Buat Database MySQL
1. aaPanel → **Database** → **Add Database**
2. Isi:
   - Database name: `permatapress_db`
   - Username: `permatapress_user`
   - Password: *(buat password kuat)*
   - Encoding: `utf8mb4`

### 1.3 Buat Website di aaPanel
1. aaPanel → **Website** → **Add Site**
2. Domain: `app.permatapress.co.id` (atau domain Anda)
3. PHP Version: **PHP 8.4**
4. Root Directory: `/www/wwwroot/app.permatapress.co.id`
5. ✅ Centang **SSL** (Let's Encrypt)

---

## Tahap 2: Deploy WordPress Backend

### 2.1 Upload WordPress
```bash
# SSH ke server
cd /www/wwwroot/app.permatapress.co.id

# Buat folder wp-backend
mkdir wp-backend

# Upload seluruh isi folder wp-backend/ dari lokal ke server
# Bisa pakai SCP, SFTP, atau aaPanel File Manager
```

> **Tip:** Upload via aaPanel → File Manager → Upload. Atau gunakan:
> ```bash
> scp -r ./wp-backend/* user@server:/www/wwwroot/app.permatapress.co.id/wp-backend/
> ```

### 2.2 Buat Database di aaPanel

> ⚠️ **Catatan:** Database ini berasal dari backup web sebelumnya (hosting lama cPanel).
> Nama database lokal: `abih6258_permata`. Di server kita buat database baru.

1. Buka **aaPanel → Database → Add Database**
2. Isi:
   - Database name: `permatapress_db`
   - Username: `permatapress_user`
   - Password: *(buat password baru yang kuat, CATAT!)*
   - Encoding: **utf8mb4**
3. Klik **Submit**

### 2.3 Export Database dari Lokal (Laragon)

```bash
# Di komputer lokal (Laragon terminal)
mysqldump -u root abih6258_permata > permatapress_backup.sql
```

> File `permatapress_backup.sql` akan berisi semua tabel dengan prefix `wp_`
> termasuk products, settings homepage, contact info, dll.

### 2.4 Import Database ke Server

**Cara 1 — Via aaPanel (Mudah):**
1. aaPanel → **Database** → klik ikon **Import** di sebelah `permatapress_db`
2. Upload file `permatapress_backup.sql`
3. Klik **Import**

**Cara 2 — Via SSH:**
```bash
# Upload file SQL ke server dulu (via SCP/SFTP)
scp permatapress_backup.sql root@SERVER_IP:/tmp/

# SSH ke server, lalu import
mysql -u permatapress_user -p permatapress_db < /tmp/permatapress_backup.sql
```

**Cara 3 — Via phpMyAdmin:**
1. aaPanel → **Database** → klik **phpMyAdmin**
2. Pilih database `permatapress_db`
3. Tab **Import** → pilih file → klik **Go**

### 2.5 Update URL Lama di Database

Karena database dari web sebelumnya, URL masih mengarah ke domain/path lama.
Jalankan query SQL berikut (via phpMyAdmin atau SSH):

```sql
-- 1. Update siteurl dan home
UPDATE wp_options SET option_value = 'https://app.permatapress.co.id/wp-backend'
WHERE option_name IN ('siteurl', 'home');

-- 2. Verifikasi hasilnya
SELECT option_name, option_value FROM wp_options
WHERE option_name IN ('siteurl', 'home');
```

Via SSH:
```bash
mysql -u permatapress_user -p permatapress_db -e "
UPDATE wp_options SET option_value = 'https://app.permatapress.co.id/wp-backend'
WHERE option_name IN ('siteurl', 'home');
"
```

### 2.6 Search-Replace URL di Seluruh Database

URL localhost Laragon tersimpan di post content, media attachment, serialized data, dll.
Gunakan **WP-CLI** untuk replace secara aman (termasuk data serialized):

```bash
cd /www/wwwroot/app.permatapress.co.id/wp-backend

# Install WP-CLI jika belum ada
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
chmod +x wp-cli.phar
mv wp-cli.phar /usr/local/bin/wp

# Cek dulu (dry-run)
wp search-replace 'http://localhost/permatapress/wp-backend' 'https://app.permatapress.co.id/wp-backend' --dry-run --allow-root

# Jika hasilnya benar, jalankan
wp search-replace 'http://localhost/permatapress/wp-backend' 'https://app.permatapress.co.id/wp-backend' --allow-root
```

### 2.7 Update wp-config.php di Server

Edit `/www/wwwroot/app.permatapress.co.id/wp-backend/wp-config.php`:

```php
<?php
// HTTPS handling untuk reverse proxy
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

// ============ UBAH INI SESUAI SERVER ============
define('DB_NAME', 'permatapress_db');
define('DB_USER', 'permatapress_user');
define('DB_PASSWORD', 'PASSWORD_BARU_ANDA');
define('DB_HOST', 'localhost');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');

// URL WordPress (sesuaikan dengan domain)
define('WP_HOME', 'https://app.permatapress.co.id/wp-backend');
define('WP_SITEURL', 'https://app.permatapress.co.id/wp-backend');
// ================================================

// ... sisanya biarkan sama (auth keys, table prefix, dll)
```

> ⚠️ **PENTING:**
> - Hapus semua logic `$schema`/`$host`/`$path` dinamis yang ada di baris atas. Ganti dengan URL statis.
> - Password harus sesuai dengan yang dibuat di langkah 2.2.
> - File ini sudah di-protect dengan `git update-index --assume-unchanged` agar tidak tertimpa saat `git pull`.

### 2.8 Set Permission
```bash
cd /www/wwwroot/app.permatapress.co.id/wp-backend

# Set ownership
chown -R www:www .

# Set permissions
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;

# wp-content harus writable
chmod -R 775 wp-content/uploads
chmod -R 775 wp-content/mu-plugins
```

### 2.9 Verifikasi WordPress
Buka `https://app.permatapress.co.id/wp-backend/wp-admin/` — pastikan bisa login.

---

## Tahap 3: Konfigurasi Nuxt Frontend untuk Production

### 3.1 Update API Base URL

> ⚠️ **KRITIS:** Ada 5 file yang menggunakan URL localhost hardcoded. Semua harus diubah.

**Buat file `.env` di root project:**

```bash
# /www/wwwroot/app.permatapress.co.id/frontend/.env
NUXT_PUBLIC_WP_API_BASE=https://app.permatapress.co.id/wp-backend/index.php
```

**Update `nuxt.config.ts`** — tambahkan `runtimeConfig`:

```typescript
export default defineNuxtConfig({
  // ... config yang sudah ada ...
  
  runtimeConfig: {
    public: {
      wpApiBase: process.env.NUXT_PUBLIC_WP_API_BASE || 'http://localhost/permatapress/wp-backend/index.php'
    }
  }
})
```

**Update semua file yang hardcode URL** — ganti `wpApiBase` hardcoded dengan `useRuntimeConfig()`:

| # | File | Baris | Ganti |
|---|------|-------|-------|
| 1 | `app/stores/useBookStore.ts` | 41 | `const wpApiBase = '...'` |
| 2 | `app/pages/katalog.vue` | 148 | `const wpApiBase = '...'` |
| 3 | `app/pages/index.vue` | 189 | `const wpApiBase = '...'` |
| 4 | `app/pages/contact.vue` | 194 | `const wpApiBase = '...'` |
| 5 | `app/pages/buku/[slug].vue` | 139 | `const wpApiBase = '...'` |

**Cara mengganti** — di setiap file, ubah:
```typescript
// SEBELUM (hardcoded)
const wpApiBase = 'http://localhost/permatapress/wp-backend/index.php'

// SESUDAH (dynamic)
const config = useRuntimeConfig()
const wpApiBase = config.public.wpApiBase as string
```

> Untuk `useBookStore.ts`, tambahkan `useRuntimeConfig()` di dalam function body.

### 3.2 Build Nuxt untuk Production
```bash
cd /www/wwwroot/app.permatapress.co.id/frontend

# Install dependencies
npm install

# Build production
npm run build
```

Hasil build ada di folder `.output/`

### 3.3 Jalankan dengan PM2
```bash
# Start Nuxt SSR dengan PM2
PORT=3000 pm2 start .output/server/index.mjs --name "permatapress-frontend"

# Simpan konfigurasi PM2 agar auto-start saat reboot
pm2 save
pm2 startup
```

Cek status:
```bash
pm2 status
pm2 logs permatapress-frontend
```

---

## Tahap 4: Konfigurasi Apache (Reverse Proxy + WordPress)

### 4.1 Virtual Host Configuration
Di aaPanel → **Website** → klik domain → **Config** (Apache config), atau edit file di:
`/www/server/panel/vhost/apache/app.permatapress.co.id.conf`

```apache
<VirtualHost *:443>
    ServerName app.permatapress.co.id
    ServerAlias www.app.permatapress.co.id

    DocumentRoot /www/wwwroot/app.permatapress.co.id

    # ========== WordPress Backend ==========
    Alias /wp-backend /www/wwwroot/app.permatapress.co.id/wp-backend
    <Directory /www/wwwroot/app.permatapress.co.id/wp-backend>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
        
        <FilesMatch \.php$>
            SetHandler "proxy:unix:/tmp/php-cgi-84.sock|fcgi://localhost"
        </FilesMatch>
    </Directory>

    # ========== Nuxt Frontend (Reverse Proxy) ==========
    # Semua request selain /wp-backend diteruskan ke Nuxt
    ProxyPreserveHost On
    ProxyPass /wp-backend !
    ProxyPass / http://127.0.0.1:3000/
    ProxyPassReverse / http://127.0.0.1:3000/

    # Enable required Apache modules
    # (pastikan sudah aktif: proxy, proxy_http, rewrite, headers)

    # SSL (dikelola aaPanel / Let's Encrypt)
    SSLEngine on
    SSLCertificateFile /www/server/panel/vhost/cert/app.permatapress.co.id/fullchain.pem
    SSLCertificateKeyFile /www/server/panel/vhost/cert/app.permatapress.co.id/privkey.pem

    # Security Headers
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options SAMEORIGIN
    Header always set Referrer-Policy strict-origin-when-cross-origin

    ErrorLog /www/wwwlogs/app.permatapress.co.id-error_log
    CustomLog /www/wwwlogs/app.permatapress.co.id-access_log combined
</VirtualHost>

# HTTP → HTTPS Redirect
<VirtualHost *:80>
    ServerName app.permatapress.co.id
    ServerAlias www.app.permatapress.co.id
    RewriteEngine On
    RewriteRule ^(.*)$ https://%{HTTP_HOST}$1 [R=301,L]
</VirtualHost>
```

### 4.2 Aktifkan Apache Modules
```bash
# Pastikan modul proxy aktif
a2enmod proxy proxy_http rewrite headers ssl

# Restart Apache
systemctl restart httpd
# atau
service httpd restart
```

> **aaPanel:** Bisa juga aktifkan dari aaPanel → Software → Apache → Settings → Modules

### 4.3 WordPress .htaccess
Buat/edit `/www/wwwroot/app.permatapress.co.id/wp-backend/.htaccess`:

```apache
# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /wp-backend/
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /wp-backend/index.php [L]
</IfModule>
# END WordPress

# CORS untuk REST API (agar Nuxt bisa akses)
<IfModule mod_headers.c>
    Header set Access-Control-Allow-Origin "*"
    Header set Access-Control-Allow-Methods "GET, POST, OPTIONS"
    Header set Access-Control-Allow-Headers "Content-Type, Authorization"
</IfModule>
```

---

## Tahap 5: WordPress REST API CORS

Tambahkan di `wp-config.php` (sebelum `require_once ABSPATH . 'wp-settings.php'`):

```php
// Izinkan CORS untuk REST API
define('ALLOW_CORS', true);
```

Dan pastikan mu-plugin tetap ada di:
`wp-backend/wp-content/mu-plugins/permatapress-rest-api.php`

---

## Tahap 6: Post-Deployment Checklist

### ✅ Verifikasi
| # | Item | Cara Cek |
|---|------|----------|
| 1 | WordPress Admin | Buka `https://app.permatapress.co.id/wp-backend/wp-admin/` |
| 2 | REST API Products | `curl https://app.permatapress.co.id/wp-backend/index.php?rest_route=/wp/v2/product&per_page=1` |
| 3 | REST API Contact | `curl https://app.permatapress.co.id/wp-backend/index.php?rest_route=/permatapress/v1/contact` |
| 4 | REST API Homepage | `curl https://app.permatapress.co.id/wp-backend/index.php?rest_route=/permatapress/v1/homepage` |
| 5 | Nuxt Homepage | Buka `https://app.permatapress.co.id/` |
| 6 | Katalog Page | Buka `https://app.permatapress.co.id/katalog` |
| 7 | Contact Page | Buka `https://app.permatapress.co.id/contact` |
| 8 | Checkout Page | Buka `https://app.permatapress.co.id/checkout` |
| 9 | Book Detail | Klik salah satu buku dari katalog |
| 10 | WhatsApp Checkout | Isi form checkout → klik "Pesan via WhatsApp" |

### ⚠️ Troubleshooting

**502 Bad Gateway:**
- Nuxt belum jalan → cek `pm2 status` dan `pm2 logs`
- Port salah → pastikan PORT=3000 sesuai dengan ProxyPass di Apache

**REST API return error:**
- Cek permalink WordPress: Settings → Permalinks → simpan ulang
- Pastikan `.htaccess` benar
- Cek CORS headers

**Gambar produk tidak muncul:**
- Pastikan `wp-content/uploads/` writable
- Update URL di media library jika masih pakai localhost

**CSS/JS tidak loading:**
- Rebuild Nuxt: `npm run build`
- Restart PM2: `pm2 restart permatapress-frontend`

---

## Tahap 7: Maintenance

### Update Konten (dari WP Admin)
- **Produk:** WP Admin → Products
- **Contact Info:** Settings → Pengaturan Kontak
- **Homepage:** Settings → Pengaturan Homepage

### Update Code via Git Pull

> **Prerequisite:** Repo harus sudah di-clone di server saat deploy pertama kali.

#### A. Setup Awal (Sekali Saja)

```bash
cd /www/wwwroot/app.permatapress.co.id

# Clone repo ke folder sementara
git clone https://github.com/abietechno/tokobukupermatapress.git temp-repo

# Pindahkan isi git ke root project
mv temp-repo/.git .
mv temp-repo/.gitignore .
rm -rf temp-repo

# Reset agar git mengenali state file yang sudah ada
git reset HEAD

# Pastikan git tidak tracking perubahan lokal wp-config.php (berisi password server)
git update-index --assume-unchanged wp-backend/wp-config.php
```

> ⚠️ **PENTING:** `wp-config.php` di server memiliki kredensial berbeda dari repo.
> Perintah `--assume-unchanged` memastikan `git pull` tidak menimpa config server.

#### B. Deploy Update (Setiap Ada Perubahan)

```bash
cd /www/wwwroot/app.permatapress.co.id

# 1. Pull kode terbaru
git pull origin main

# 2. Install dependencies (jika ada perubahan package.json)
npm install

# 3. Build ulang Nuxt untuk production
npm run build

# 4. Restart Nuxt SSR
pm2 restart permatapress-frontend

# 5. (Opsional) Restart Apache jika ada perubahan .htaccess
systemctl restart httpd
```

#### C. Jika Ada Konflik Saat Pull

```bash
# Cek file yang konflik
git status

# Opsi 1: Simpan perubahan lokal, pull, lalu terapkan ulang
git stash
git pull origin main
git stash pop

# Opsi 2: Reset paksa ke versi repo (⚠️ perubahan lokal hilang)
git fetch origin
git reset --hard origin/main
```

> ⚠️ Setelah `reset --hard`, pastikan cek ulang `wp-config.php` karena
> bisa saja tertimpa. Jalankan lagi `git update-index --assume-unchanged wp-backend/wp-config.php`.

#### D. Script Otomatis (Opsional)

Buat file `/www/wwwroot/app.permatapress.co.id/deploy.sh`:

```bash
#!/bin/bash
set -e

APP_DIR="/www/wwwroot/app.permatapress.co.id"
LOG_FILE="$APP_DIR/deploy.log"

echo "========================================" >> $LOG_FILE
echo "Deploy started: $(date)" >> $LOG_FILE

cd $APP_DIR

# Pull latest
git pull origin main 2>&1 | tee -a $LOG_FILE

# Install & build
npm install 2>&1 | tee -a $LOG_FILE
npm run build 2>&1 | tee -a $LOG_FILE

# Restart services
pm2 restart permatapress-frontend 2>&1 | tee -a $LOG_FILE

echo "Deploy finished: $(date)" >> $LOG_FILE
echo "========================================" >> $LOG_FILE

echo "✅ Deploy selesai!"
```

```bash
# Beri permission executable
chmod +x /www/wwwroot/app.permatapress.co.id/deploy.sh

# Jalankan deploy
./deploy.sh
```

### Backup
```bash
# Backup database
mysqldump -u permatapress_user -p permatapress_db > backup_$(date +%Y%m%d).sql

# Backup uploads
tar -czf uploads_backup.tar.gz wp-backend/wp-content/uploads/
```

---

## 📁 File Penting di Server

```
/www/wwwroot/
├── permatapress.co.id/                    ← WEB LAMA (jangan sentuh!)
│
└── app.permatapress.co.id/                ← DEMO WEB BARU
    ├── .git/                              ← Git repo
    ├── .gitignore
    ├── deploy.sh                          ← Script deploy otomatis
    ├── nuxt.config.ts                     ← Nuxt config + runtimeConfig
    ├── package.json
    ├── .env                               ← API URL config (NUXT_PUBLIC_WP_API_BASE)
    ├── .output/                           ← Build output (setelah npm run build)
    ├── app/                               ← Source code Nuxt
    │
    └── wp-backend/
        ├── wp-config.php                  ← DB config + URL (JANGAN git pull)
        ├── wp-config-production.php       ← Template config production
        ├── .htaccess                      ← Rewrite + CORS
        └── wp-content/
            ├── mu-plugins/
            │   └── permatapress-rest-api.php  ← REST API + Admin Settings
            └── uploads/                   ← Media files
```
