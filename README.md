# FoodSave — Platform Penyelamatan Surplus Makanan Layak Konsumsi (SDG 2: Zero Hunger)

**FoodSave** adalah aplikasi web *full-stack* berbasis **Laravel 13** yang menjembatani pelaku usaha kuliner (restoran, toko roti, katering, dan hotel) yang memiliki surplus makanan layak konsumsi menjelang jam tutup operasional dengan panti asuhan maupun komunitas prasejahtera terverifikasi.

* **Repositori GitHub:** `https://github.com/baedo23/tubes-kelompok1-2A.git`
* **Kolaborator Dosen Pengampu:** `@rudyekoprasetya`
* **Tech Stack:** PHP 8.x, Laravel 13, MySQL, Blade UI, Bootstrap 5.3

---

## 1. Latar Belakang Masalah & Relevansi SDGs

Setiap hari, jutaan porsi makanan layak konsumsi dari sektor kuliner terbuang menjadi limbah organik karena tidak habis terjual sebelum gerai tutup. Di sisi lain, panti asuhan dan rumah singgah membutuhkan pasokan pangan bergizi secara rutin dengan anggaran operasional yang terbatas.

Aplikasi **FoodSave** berkontribusi langsung pada pencapaian **Sustainable Development Goals (SDGs)**:
* **SDG 2: Zero Hunger (Target 2.1):** Menjamin akses pangan yang aman, bergizi, dan mencukupi bagi kelompok masyarakat rentan dan prasejahtera sepanjang tahun.
* **SDG 12: Responsible Consumption and Production (Target 12.3):** Menekan timbulan limbah pangan (*food waste*) pada tingkat ritel dan layanan makanan perkotaan.

---

## 2. Business Value & Dampak Terukur

1. **Efisiensi Biaya Operasional Mitra (*Waste Disposal Cost Reduction*):** Membantu restoran, toko roti, dan katering menekan biaya pengelolaan serta pengangkutan limbah makanan organik harian.
2. **Kalkulasi Laporan Dampak CSR Otomatis:** Sistem menghitung secara *real-time* jumlah porsi makanan yang berhasil diselamatkan dan konversi total berat limbah pangan yang dicegah dalam satuan kilogram ($\text{kg}$):

$$\text{Total Limbah Terselamatkan (kg)} = \frac{\sum (\text{Porsi Tersalurkan} \times \text{Berat per Porsi dalam gram})}{1000}$$

3. **Transparansi & Akuntabilitas Distribusi:** Setiap lembaga penerima diverifikasi kapasitas warga binaannya agar penyaluran tepat sasaran, dilengkapi kode *pickup* unik (`FS-XXXXXX`) serta unggahan foto berita acara serah terima lapangan.

---

## 3. Entity Relationship Diagram (ERD)

Skema database FoodSave menggunakan tabel autentikasi Laravel (`users`) yang diperluas dengan kolom `role` (`admin`, `merchant`, `recipient`) dan `phone`, serta terhubung ke **5 tabel utama** yang dikelola oleh masing-masing anggota kelompok:

```mermaid
erDiagram
    USERS ||--o| MERCHANTS : "memiliki profil mitra (1:1)"
    USERS ||--o| RECIPIENTS : "memiliki profil penerima (1:1)"
    MERCHANTS ||--o{ FOOD_SURPLUSES : "memposting katalog (1:N)"
    FOOD_SURPLUSES ||--o{ CLAIMS : "diklaim dalam transaksi (1:N)"
    RECIPIENTS ||--o{ CLAIMS : "mengajukan klaim kuota (1:N)"
    CLAIMS ||--o| DISTRIBUTIONS : "diverifikasi penyalurannya (1:1)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, merchant, recipient"
        string phone
    }

    MERCHANTS {
        bigint id PK
        bigint user_id FK
        string business_name
        enum category "restoran, toko_roti, katering, hotel"
        text address
        boolean is_verified
    }

    RECIPIENTS {
        bigint id PK
        bigint user_id FK
        string organization_name
        enum organization_type "panti_asuhan, komunitas_sosial, rumah_singgah, dapur_umum"
        int beneficiary_count
        text address
        boolean is_verified
    }

    FOOD_SURPLUSES {
        bigint id PK
        bigint merchant_id FK
        string title
        text description
        int initial_portions
        int remaining_portions
        int weight_per_portion "dalam gram"
        datetime expired_at
    }

    CLAIMS {
        bigint id PK
        bigint food_surplus_id FK
        bigint recipient_id FK
        int claimed_portions
        string pickup_code UK
        enum status "approved, picked_up, cancelled"
    }

    DISTRIBUTIONS {
        bigint id PK
        bigint claim_id FK
        string courier_name
        int portions_delivered
        datetime distributed_at
        string proof_photo
        text notes
        enum status "scheduled, delivered"
    }
```

---

## 4. Matriks Pembagian Tugas Tim & Git Workflow

Pengembangan proyek menerapkan standar percabangan Git (`main`, `develop`, dan `feature/*`). Setiap penggabungan kode dari cabang fitur ke `develop` dilakukan melalui *Pull Request* dan disetujui (*approved*) minimal oleh 1 anggota tim lain.

| Peran | Nama Mahasiswa | NIM | Tabel Utama | Cabang Git | Ruang Lingkup Modul & Logika Bisnis |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Anggota 1** | Baedo Hadi Perwira Achmad | `2513020033` | `merchants` | `feature/merchants` | Manajemen profil mitra kuliner, fitur verifikasi mitra oleh Admin, dan kalkulasi metrik dampak CSR. |
| **Anggota 2** | Ferandy Ega Putra Pratama | `2513020083` | `recipients` | `feature/recipients` | Manajemen profil lembaga penerima manfaat, kapasitas warga binaan, dan verifikasi kelayakan lembaga. |
| **Anggota 3** | Fensa Dwi Agustina | `2513020022` | `food_surpluses` | `feature/food-surpluses` | Publikasi katalog surplus makanan, filter kategori mitra, dan validasi batas waktu layak konsumsi. |
| **Anggota 4** | Devana Putri Yuanfatika | `2513020010` | `claims` | `feature/claims` | Transaksi klaim kuota porsi (*database transaction* & pengurangan stok otomatis) serta kode *pickup* unik. |
| **Anggota 5** | Regita Azizah Nuraini | `2513020019` | `distributions` | `feature/distributions` | Berita acara serah terima lapangan, unggah foto bukti penyaluran, dan sinkronisasi status klaim selesai. |

---

## 5. Panduan Instalasi Lokal

1. **Clone repositori proyek:**
   ```bash
   git clone https://github.com/baedo23/tubes-kelompok1-2A.git
   cd tubes-kelompok1-2A
   ```
2. **Instal dependensi PHP via Composer:**
   ```bash
   composer install
   ```
3. **Konfigurasi file `.env` dan *application key*:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan database MySQL pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=foodsave
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Buat *symbolic link* untuk penyimpanan foto bukti penyaluran:**
   ```bash
   php artisan storage:link
   ```
5. **Jalankan migrasi database dan *seeder* data awal:**
   ```bash
   php artisan migrate:fresh --seed
   ```
6. **Jalankan server pengembangan lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui peramban di alamat `http://127.0.0.1:8000/login`.

---

## 6. Akun Demo Pengujian (Seeder)

Seluruh akun bawaan menggunakan kata sandi: **`password`**

| Peran Sistem | Email Login | Keterangan Akses |
| :--- | :--- | :--- |
| **Administrator** | `admin@foodsave.id` | Verifikasi mitra & lembaga penerima, monitoring seluruh transaksi & rekap dampak CSR nasional/platform. |
| **Mitra Kuliner (`merchant`)** | `roti@foodsave.id` | Profil *Toko Roti Harum Manis*, unggah katalog surplus makanan, dan lihat laporan dampak CSR mitra. |
| **Penerima Manfaat (`recipient`)** | `panti@foodsave.id` | Profil *Panti Asuhan Kasih Bunda*, klaim kuota makanan surplus, dan pantau kode *pickup*. |