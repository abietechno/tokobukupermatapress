# 📋 Panduan Deployment PermataPress
## aaPanel + Apache + PHP 8.4 + MySQL

> **Arsitektur:** Nuxt 4 (frontend SSR) + WordPress (headless CMS backend)

---

## 📐 Struktur di Server

```
/www/wwwroot/app.permatapress.co.id/
├── frontend/          ← Nuxt app (Node.js SSR)
└── wp-backend/        ← WordPress headless CMS
```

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

### 2.2 Import Database
1. Export database lokal:
   ```bash
   # Di komputer lokal (Laragon)
   mysqldump -u root abih6258_permata > permatapress_backup.sql
   ```
2. Import ke server:
   - aaPanel → **Database** → klik database → **Import**
   - Upload file `permatapress_backup.sql`
   - Atau via SSH:
     ```bash
     mysql -u permatapress_user -p permatapress_db < permatapress_backup.sql
     ```

### 2.3 Update wp-config.php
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

> ⚠️ **PENTING:** Hapus semua logic `$schema`/`$host`/`$path` dinamis yang ada di baris atas. Ganti dengan URL statis seperti di atas.

### 2.4 Update URL di Database
Setelah import, jalankan query SQL untuk update URL lama:

```sql
UPDATE wp_options SET option_value = 'https://app.permatapress.co.id/wp-backend' 
WHERE option_name IN ('siteurl', 'home');
```

### 2.5 Set Permission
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

### 2.6 Verifikasi WordPress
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
| 1 | WordPress Admin | Buka `https://domain/wp-backend/wp-admin/` |
| 2 | REST API Products | `curl https://domain/wp-backend/index.php?rest_route=/wp/v2/product&per_page=1` |
| 3 | REST API Contact | `curl https://domain/wp-backend/index.php?rest_route=/permatapress/v1/contact` |
| 4 | REST API Homepage | `curl https://domain/wp-backend/index.php?rest_route=/permatapress/v1/homepage` |
| 5 | Nuxt Homepage | Buka `https://domain/` |
| 6 | Katalog Page | Buka `https://domain/katalog` |
| 7 | Contact Page | Buka `https://domain/contact` |
| 8 | Checkout Page | Buka `https://domain/checkout` |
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

### Update Code (setelah development)
```bash
cd /www/wwwroot/permatapress.co.id/frontend

# Pull latest code
git pull origin main

# Install & rebuild
npm install
npm run build

# Restart Nuxt
pm2 restart permatapress-frontend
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
/www/wwwroot/permatapress.co.id/
├── frontend/
│   ├── .env                          ← API URL config
│   ├── .output/                      ← Build output (setelah npm run build)
│   ├── app/                          ← Source code
│   ├── nuxt.config.ts                ← Nuxt config + runtimeConfig
│   └── package.json
│
└── wp-backend/
    ├── wp-config.php                 ← DB config + URL
    ├── wp-content/
    │   ├── mu-plugins/
    │   │   └── permatapress-rest-api.php  ← REST API + Admin Settings
    │   └── uploads/                  ← Media files
    └── .htaccess                     ← Rewrite + CORS
```
