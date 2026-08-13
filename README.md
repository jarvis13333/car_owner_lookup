# 🚗 VEHICLE INFORMATION SYSTEM

A Malaysia-focused vehicle & owner lookup system built with PHP and MySQL — plate search via camera OCR / manual input / image upload, account registration with vehicle records, batch CSV import, desktop & mobile UIs, and multilingual support.

---

## ✨ Features

- 🔍 **Plate Search**: Look up vehicle and owner details by Malaysian plate number.
- 📷 **Camera Scan**: Live camera OCR with Tesseract.js — auto-detects plates and fuzzy-matches against the database.
- ⌨️ **Manual Input**: Type a plate number and search instantly.
- 🖼️ **Image Upload**: Upload a plate photo for OCR recognition and lookup.
- 👤 **User Registration**: Register account + vehicle info (type, brand, color, year, phone).
- 📦 **Batch Import**: Download Excel/CSV template and import multiple users & vehicles at once.
- 📱 **Desktop & Mobile**: Separate desktop and mobile shells with device switch at login.
- 🌐 **Multilingual**: English, 中文, and Bahasa Melayu with one-click language switch.
- 🎨 **Comic UI**: Bold neo-brutalism / comic-style interface with thick borders and hard shadows.
- 🇲🇾 **Malaysia Ready**: Malaysian plate formats (e.g. `CCG8724`), sample data, and school / demo friendly workflow.

---

## 🏗️ Tech Stack

| Category | Technology |
| --- | --- |
| 🖥️ Frontend | PHP templates, custom CSS, vanilla JS, Tesseract.js |
| 🔙 Backend | PHP (Apache / XAMPP) |
| 🗄️ Database | MySQL / MariaDB (`mysqli`) |
| 🔐 Authentication | PHP sessions, `password_hash` (bcrypt), CSRF token |
| 🔎 OCR | Tesseract.js (client-side plate recognition) |
| 🔗 Architecture | Server-rendered pages + JSON process endpoints |
| 🛠️ Local Dev | XAMPP (Apache + MySQL + phpMyAdmin) |

---

## 🚀 Quick Start

### 1. Requirements

- PHP 7.4+ (8.x recommended)
- MySQL 5.7+ / MariaDB
- Apache (XAMPP recommended)
- Modern browser with camera permission (for Camera Scan)

### 2. Install

1. Place the project under your web root, e.g. `C:\xampp\htdocs\car_owner_lookup`
2. Create / import the database:

   ```bash
   # Local XAMPP
   mysql -u root < database.sql
   ```

   Optional patches (if upgrading an older DB):

   ```bash
   mysql -u root car_owner_lookup < database_update.sql
   mysql -u root car_owner_lookup < fix_multilang_encoding.sql
   ```

3. Edit credentials in `config/database.php` if needed:

   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'car_owner_lookup');
   ```

4. Ensure `uploads/` is writable by the web server (used for imports / media).

5. Open `http://localhost/car_owner_lookup` — the app opens directly on **Plate Search** (Camera Scan first).

### 3. Default Accounts

| Username | Password | Notes |
| --- | --- | --- |
| `admin` | `password` | Demo admin account (seeded in `database.sql`) |
| `johndoe` | `password` | Sample owner |
| `janesmith` | `password` | Sample owner |

> The bcrypt hash in `database.sql` verifies as `password` (not `password123`). Change passwords after first login in production.

Login page also pre-fills `admin` / `password` for quick demos. Choose **Desktop** or **Mobile** in the top-right device picker before signing in.

---

## 🎬 Project Walkthrough

Click the preview image below to watch the full system walkthrough:

<a href="YOUR_VIDEO_URL_HERE" target="_blank">
  <img width="100%" alt="Vehicle Information System Walkthrough" src="YOUR_PREVIEW_IMAGE_URL_HERE" style="border: 1px solid #e1e4e8;" />
</a>

> Replace `YOUR_VIDEO_URL_HERE` (e.g. Google Drive / YouTube) and `YOUR_PREVIEW_IMAGE_URL_HERE` with your demo assets.

---

## 📁 Project Structure

```text
car_owner_lookup/
├── index.php                 # Entry → redirects to plate scan
├── scan.php                  # Desktop plate search (camera / manual / upload)
├── scan_mobile.php           # Mobile plate search
├── login.php / register.php  # Auth & vehicle registration (+ batch import)
├── dashboard.php             # My info & my vehicles (desktop)
├── dashboard_mobile.php      # My info (mobile)
├── config/
│   ├── database.php          # MySQL credentials & helpers
│   ├── security.php          # CSRF, password hash, sessions, redirects
│   ├── language.php          # i18n bootstrap & language switcher
│   └── lang/
│       ├── en.php / zh.php / ms.php
├── process/                  # JSON / form handlers
│   ├── login_process.php
│   ├── register_process.php
│   ├── search_process.php
│   ├── fuzzy_search_process.php
│   ├── list_plates.php
│   ├── import_process.php
│   ├── download_template.php
│   ├── switch_device.php
│   └── logout_process.php
├── assets/
│   ├── css/
│   │   ├── style.css         # Comic desktop UI
│   │   └── comic-mobile.css  # Mobile shell
│   └── js/
│       ├── scan.js           # OCR + search UX
│       ├── login.js / register.js / import.js
│       ├── language.js
│       └── translations.js   # Frontend i18n strings
├── uploads/                  # Uploaded files
├── database.sql              # Full schema + seed data
├── database_update.sql       # Incremental schema updates
└── .htaccess                 # Security headers & DirectoryIndex
```

---

## 🔎 How Plate Search Works

| Mode | Flow |
| --- | --- |
| **Camera Scan** | Start camera → OCR reads plate → fuzzy match to DB → show owner & vehicle |
| **Manual Input** | Type plate → exact / fuzzy match → show result |
| **Upload Image** | Upload JPG/PNG → OCR → match → show result |

Search does **not** require login. Register / login is used to create accounts, import data, and view **My Info**.

---

## 🖼️ Project Screenshots

<table border="0">
  <tr>
    <td width="50%">
      <img width="100%" alt="Plate Search — Camera Scan" src="YOUR_SCREENSHOT_1_URL" />
    </td>
    <td width="50%">
      <img width="100%" alt="Plate Search — Result" src="YOUR_SCREENSHOT_2_URL" />
    </td>
  </tr>
  <tr>
    <td width="50%">
      <img width="100%" alt="Login / Device Picker" src="YOUR_SCREENSHOT_3_URL" />
    </td>
    <td width="50%">
      <img width="100%" alt="My Information / Dashboard" src="YOUR_SCREENSHOT_4_URL" />
    </td>
  </tr>
</table>

> Replace `YOUR_SCREENSHOT_*_URL` with GitHub / Drive image URLs (or paths under `docs/screenshots/` if you add them to the repo).

---

## 📝 Notes

- Entry page is **Plate Search** (`scan.php` / `scan_mobile.php`), not login.
- Face recognition pages redirect to plate search (feature removed from the vehicle workflow).
- Multilingual DB fields use `English | Malay | 中文` and are localised via `localizeMultilang()`.
- For production: change default passwords, set a strong DB user/password, and restrict `uploads/` & `config/` access.
