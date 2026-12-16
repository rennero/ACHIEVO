# ACHIEVO — Find Your Next Achievement

**ACHIEVO** adalah platform informasi dan katalog kompetisi yang dirancang untuk mahasiswa menemukan berbagai peluang kompetisi teknologi di seluruh Indonesia.

ACHIEVO menyediakan katalog kompetisi dari berbagai bidang, mulai dari Programming, Cyber Security, UI/UX Design, Data Science, Artificial Intelligence, hingga bidang teknologi dan inovasi lainnya.

ACHIEVO memiliki dua bagian utama:
- **Public Website:** Platform bagi pengunjung untuk menjelajahi katalog dan informasi kompetisi.
- **Admin Panel:** Antarmuka administrator untuk menambahkan, melihat, mengedit, dan menghapus informasi kompetisi.

---

## 1. Project Information

| Information | Description |
|---|---|
| Project Name | ACHIEVO |
| Tagline | Find Your Next Achievement |
| Project Type | Competition Discovery Platform |
| Target Users | Mahasiswa |
| Platform | Web Application |
| Development Stage | Frontend Completed |
| Backend | PHP Native |
| Database | Planned — MySQL |

## 2. Main Features

### Public Website

- Homepage ACHIEVO.
- Competition catalog.
- Competition categories.
- Horizontal competition carousel.
- Competition search.
- Category filtering.
- Competition detail page.
- Competition poster display.
- Competition information and deadlines.
- Original source links.
- Registration links.

### Admin Panel

- Admin login interface.
- Admin dashboard.
- Add competition.
- View competition catalog.
- Edit competition information.
- Delete competition.
- Total competition counter.
- Competition poster upload interface.

### Temporary Data Simulation

Pada tahap pengembangan frontend, ACHIEVO menggunakan penyimpanan sementara untuk menguji integrasi antara Admin Panel dan Public Website.

Admin dapat mengisi formulir kompetisi, menyimpan data sementara, dan melihat hasilnya langsung pada katalog serta halaman detail publik.

Data simulasi tidak disimpan secara permanen di database.

## 3. Competition Categories

ACHIEVO memiliki 10 kategori utama:

1. Programming & Hackathon
2. Cyber Security & CTF
3. UI/UX Design
4. Data Science
5. Artificial Intelligence
6. Robotics & IoT
7. Game Development
8. Business & Startup
9. Scientific Writing
10. Technology Innovation

## 4. Technology Stack

**Frontend**
- HTML5
- CSS3
- Vanilla JavaScript

**Backend**
- PHP Native

**Development Environment**
- PHP Built-in Development Server
- Laragon
- Visual Studio Code / Antigravity IDE

**Temporary Storage**
- JavaScript sessionStorage (untuk simulasi, apabila sudah diaktifkan pada implementasi)

**Planned Database**
- MySQL

## 5. Project Structure

```text
ACHIEVO/
│
├── admin/
│   ├── assets/
│   │   ├── css/
│   │   │   ├── admin.css
│   │   │   └── login.css
│   │   │
│   │   └── js/
│   │       └── admin.js
│   │
│   ├── competitions/
│   │   ├── _form_fields.php
│   │   ├── create.php
│   │   ├── delete.php
│   │   ├── edit.php
│   │   └── index.php
│   │
│   ├── includes/
│   │   ├── bootstrap.php
│   │   └── layout.php
│   │
│   ├── dashboard.php
│   ├── login.php
│   └── logout.php
│
├── assets/
│   ├── css/
│   │   ├── animations.css
│   │   ├── cards.css
│   │   ├── categories.css
│   │   ├── detail.css
│   │   ├── hero.css
│   │   ├── navbar.css
│   │   ├── responsive.css
│   │   ├── style.css
│   │   └── variables.css
│   │
│   ├── images/
│   │   └── logo/
│   │       └── achievo-mark.svg
│   │
│   └── js/
│       ├── animations.js
│       ├── carousel.js
│       ├── filters.js
│       ├── main.js
│       └── search.js
│
├── config/
│   └── app.php
│
├── includes/
│   ├── category-section.php
│   ├── competition-card.php
│   ├── navbar.php
│   └── search-bar.php
│
├── pages/
│   └── about.php
│
├── services/
│   └── CompetitionService.php
│
├── .gitignore
├── detail.php
├── index.php
├── README.md
└── search.php
```

## 6. Installation & Setup

### Requirements

Pastikan perangkat memiliki:
- PHP 8.x atau versi yang kompatibel.
- Laragon atau PHP CLI.
- Web browser.
- Code editor.

### Run Project

Buka terminal pada direktori utama project ACHIEVO.

Jalankan PHP Built-in Development Server:

```bash
php -S localhost:8000
```

Buka browser dan akses:

**Public Website**

```text
http://localhost:8000/
```

**Admin Panel**

```text
http://localhost:8000/admin/login.php
```

Pastikan PHP tersedia melalui PATH atau gunakan lokasi executable PHP yang terpasang di komputer.

## 7. Design Concept

ACHIEVO menggunakan desain monochrome dengan karakter visual modern, minimalis, dan futuristik.

### Color Palette

| Color | Hex Code | Usage |
|---|---|---|
| Primary Background | #080808 | Main background |
| Secondary Background | #111111 | Secondary sections |
| Card Background | #181818 | Competition cards |
| Border | #303030 | Borders and separators |
| Primary Text | #FFFFFF | Main typography |
| Secondary Text | #A1A1AA | Supporting text |

### Typography

- Space Grotesk — Headings.
- Inter — Body text.
- Press Start 2P — Small decorative pixel elements.

## 8. Development Status

| Component | Status |
|---|---|
| Public Homepage | Completed |
| Competition Catalog | Completed |
| Category Navigation | Completed |
| Competition Carousel | Completed |
| Search & Filter | Completed |
| Competition Detail Page | Completed |
| Admin Login Interface | Frontend Completed |
| Admin Dashboard | Frontend Completed |
| Add Competition | Frontend Completed |
| Edit Competition | Frontend Completed |
| Delete Competition | Frontend Completed |
| Temporary Data Simulation | Demo / Testing |
| MySQL Integration | Planned |
| Permanent Data Storage | Planned |
| Automatic 60-Day Expiration | Planned |

## 9. Future Development

Rencana pengembangan ACHIEVO selanjutnya:

- Integrasi database MySQL.
- Implementasi autentikasi administrator menggunakan PHP Session.
- Implementasi CRUD kompetisi dengan database.
- Penyimpanan poster kompetisi pada server.
- Pengelolaan kategori melalui database.
- Penghapusan otomatis kompetisi setelah 60 hari sejak pertama dipublikasikan.
- Validasi dan keamanan input serta upload file.
- Deployment website agar dapat diakses secara online.

## 10. Project Goal

ACHIEVO bertujuan menjadi platform yang memudahkan mahasiswa dalam menemukan informasi kompetisi dari berbagai bidang.

Melalui katalog yang terorganisasi dan sistem pengelolaan kompetisi yang sederhana, ACHIEVO diharapkan dapat memperluas akses informasi peluang pengembangan diri dan prestasi bagi generasi muda Indonesia.

---

**ACHIEVO — Find Your Next Achievement.**