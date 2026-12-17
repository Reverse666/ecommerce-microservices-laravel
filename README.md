# E-Commerce Microservices — Laravel, API Gateway, JWT & Observability

Tugas Mata Kuliah **MKU321419** — Informatika, Universitas Nurul Jadid (UNUJA)  
**Arya Saputra Wicaksono** (NIM: `2421400098`)
**Ahmad Ezra Ali Azzaki**  (NIM: `2421400091`)

---

## Arsitektur Layanan

Proyek ini terdiri dari 4 aplikasi Laravel independen yang berkomunikasi melalui HTTP REST API:

| Layanan | Port | Database / Penyimpanan | Peran Utama |
| :--- | :---: | :--- | :--- |
| `api-gateway` | `8000` | Stateless (`storage/app/private/observability.json`) | Routing terpusat (`/api/*`), injeksi/penerusan `X-Trace-Id`, pencatatan 5 metrik observability, & Web Dashboard (`/dashboard`) |
| `service-katalog` | `8001` | MySQL (`db_katalog`) | Manajemen data & stok produk (`/api/produk`) |
| `service-pesanan` | `8002` | MySQL (`db_pesanan`) | Manajemen pesanan (`/api/pesanan`, wajib JWT) & cek/kurangi stok sinkron ke `service-katalog` |
| `service-pembayaran` | `8003` | MySQL (`db_pembayaran`) | Proses pembayaran (`/api/pembayaran`, wajib JWT) & validasi pesanan sinkron ke `service-pesanan` |

---

## Cara Menjalankan Proyek Secara Lokal (Laragon)

1. **Buat 3 Database MySQL** di Laragon (HeidiSQL / phpMyAdmin / MySQL CLI):
   - `db_katalog`
   - `db_pesanan`
   - `db_pembayaran`

2. **Konfigurasi Environment (`.env`)** pada keempat folder (`api-gateway`, `service-katalog`, `service-pesanan`, `service-pembayaran`):
   - Salin `.env.example` menjadi `.env`:
     ```powershell
     Copy-Item .env.example .env
     ```
   - Sesuaikan koneksi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada masing-masing service.
   - Pastikan nilai `JWT_SECRET` **sama persis** di seluruh layanan (`api-gateway`, `service-pesanan`, dan `service-pembayaran`).

3. **Instal Dependensi & Jalankan Migrasi** pada masing-masing folder layanan:
   ```powershell
   composer install
   php artisan key:generate
   ```
   Khusus pada `service-katalog`, `service-pesanan`, dan `service-pembayaran`, jalankan juga migrasi database:
   ```powershell
   php artisan migrate
   ```

4. **Jalankan Keempat Server Laravel** pada terminal terpisah:
   ```powershell
   # Terminal 1 — API Gateway
   cd api-gateway; php artisan serve --port=8000

   # Terminal 2 — Service Katalog
   cd service-katalog; php artisan serve --port=8001

   # Terminal 3 — Service Pesanan
   cd service-pesanan; php artisan serve --port=8002

   # Terminal 4 — Service Pembayaran
   cd service-pembayaran; php artisan serve --port=8003
   ```

---

## Tautan & Endpoint Penting

- **Spesifikasi Kontrak API (OpenAPI 3.0.3 — 15 Endpoint Utama + 2 Endpoint Pendukung)**: [openapi.yaml](./openapi.yaml)
- **Generate Token JWT Uji (`valid_token` & `expired_token`)**: `GET http://127.0.0.1:8000/api/auth/test-tokens`
- **Observability Web Dashboard**: `GET http://127.0.0.1:8000/dashboard`
- **Observability Metrics JSON (5 Metrik + Distributed Trace)**: `GET http://127.0.0.1:8000/api/metrics`
