# Unknown. — Portfolio & Project Showcase Platform

Aplikasi portofolio pengembang web berbasis Laravel dengan katalog proyek publik, galeri dokumentasi lightbox, formulir kontak berantrean (queue) dengan rate limiting, REST API, serta console admin terpadu.

## Deskripsi Domain & Fitur Utama

- **Domain:** Portofolio Pengembang Web & Katalog Proyek (`Portfolio & Project Showcase`).
- **Field Khusus Domain:** `project_date`, `slug`, `tech`, `link`, `status` (`published`/`draft`), dan `thumbnail` pada tabel `projects`.
- **Halaman Publik:**
  - `/` (`home`): Hero full-bleed, proyek pilihan, ringkasan arsitektur sistem, keahlian, dan pengalaman.
  - `/about`, `/experience`, `/education`, `/skills`, `/resume`: Latar belakang pengembang, riwayat peran, pendidikan, peta teknologi, dan ringkasan CV siap cetak.
  - `/projects` & `/projects/{slug}`: Daftar proyek dengan pencarian, filter kategori, filter teknologi, pengurutan (`terbaru`, `terlama`, `tanggal_terbaru`, `tanggal_terlama`), paginasi `withQueryString()`, serta detail proyek dan galeri lightbox.
  - `/contact`: Formulir kontak dengan rate limiting (`throttle:contact`, batas 3 permintaan/menit) dan penyimpanan pesan secara asinkron melalui queue `SendContactNotification`.
- **Console Admin (`/dashboard`):**
  - Dilindungi middleware `auth`, `verified`, dan `admin` (`EnsureAdmin`).
  - Ringkasan metrik, tabel proyek bertab (`Published`, `Draft`, `Trash`), soft delete / restore / force delete, manajemen galeri (maksimal 10 gambar per proyek), manajemen **Skills**, **Experience**, **Kategori**, **Pesan Masuk**, serta pembersihan dan pemantauan cache/queue.

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string role
        string photo
        timestamp email_verified_at
    }

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
    }

    TECHNOLOGIES {
        bigint id PK
        string name
        string color
    }

    PROJECTS {
        bigint id PK
        string title
        string slug UK
        text description
        string tech
        string link
        string status
        date project_date
        string thumbnail
        bigint category_id FK
        bigint tech_id FK
        timestamp deleted_at
    }

    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
    }

    SKILLS {
        bigint id PK
        string name
        string description
        tinyint level
    }

    EXPERIENCES {
        bigint id PK
        string position
        string company
        string start_year
        string end_year
        text description
    }

    EDUCATIONS {
        bigint id PK
        string degree
        string institution
        string start_year
        string end_year
        string gpa
    }

    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }

    CATEGORIES ||--o{ PROJECTS : categorizes
    TECHNOLOGIES ||--o{ PROJECTS : tags
    PROJECTS ||--o{ PROJECT_IMAGES : has
```

## Cara Instalasi Lokal

1. **Clone repository & masuk ke direktori proyek:**
   ```bash
   git clone <url-repository>
   cd PPWL-565972-Task
   ```

2. **Pasang dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan pada `.env` konfigurasi database MySQL sudah sesuai dan aktifkan driver database untuk queue dan cache:
   ```env
   QUEUE_CONNECTION=database
   CACHE_STORE=database
   ```

4. **Migrasi, seeder (22 proyek + gambar SVG otomatis), dan symbolic link storage:**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **Jalankan server, queue worker, dan pengujian:**
   ```bash
   # Terminal 1
   php artisan serve

   # Terminal 2
   php artisan queue:work --tries=2 --sleep=3

   # Menjalankan test suite
   php artisan test
   ```

## Akun Contoh

| Role | Email | Password | Akses |
| --- | --- | --- | --- |
| Admin | `admin@example.com` | `password` | Penuh (`/dashboard`, CRUD proyek, skill, experience, kategori, pesan masuk) |
| User | `user@example.com` | `password` | Profil (`/profile`), ditolak `403` pada console admin |

## Daftar Endpoint REST API

Seluruh endpoint API di bawah ini dibatasi oleh rate limiter `throttle:portfolio-api` (60 permintaan/menit per IP).

| Method | Endpoint | Deskripsi |
| --- | --- | --- |
| `GET` | `/api/projects` | Daftar proyek terpublikasi dengan filter `search`, `category`, `technology`, `sort`, dan paginasi `per_page` |
| `GET` | `/api/projects/{slug}` | Detail proyek terpublikasi berdasarkan `slug` beserta relasi kategori, teknologi, dan galeri |
| `GET` | `/api/categories` | Daftar seluruh kategori beserta jumlah proyek (`projects_count`) |
| `GET` | `/api/technologies` | Daftar teknologi beserta jumlah proyek terpublikasi (`projects_count`) |

### Rate Limit Form Kontak

- `POST /contact` dilindungi oleh `throttle:contact` dengan batas **3 permintaan per menit** per alamat IP (permintaan ke-4 mengembalikan HTTP `429 Too Many Requests`).

## Deployment dengan Docker Compose

Proyek menyediakan [Dockerfile](Dockerfile) dan [docker-compose.yml](docker-compose.yml) yang menjalankan tiga layanan: `app` (server Laravel port `8000`), `queue` (`queue:work`), dan `db` (MySQL `8.0`).

```bash
# Build dan jalankan seluruh container di latar belakang
docker compose up -d --build

# Periksa status container (app, queue, db harus berstatus running)
docker compose ps

# Jalankan seeder jika pertama kali deploy
docker compose exec app php artisan db:seed
```

Akses aplikasi melalui `http://localhost:8000` (Deploy (hostinger): https://arif-porto.trpl25.com/).

## Video UAS

- Video demo & bedah kode: `https://drive.google.com/file/d/1bGjkZHvi49qLQ324zEKFkMRTnehEuKUp/view?usp=sharing`
