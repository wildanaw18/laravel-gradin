# Courier Master Data API (Laravel)

RESTful API untuk manajemen master data **Kurir / Courier** menggunakan Laravel 13.

## Fitur Utama

- **Master Data Kurir** dengan kolom terstruktur (`code`, `name`, `email`, `phone`, `level` 1–5, `vehicle_type`, `license_plate`, `area`, `is_active`, `registered_at`).
- **CRUD API Lengkap** (`index`, `store`, `show`, `update`, `destroy`) di `/api/couriers`.
- **Pagination & Sorting**:
  - Default diurutkan berdasarkan `name` (`asc`).
  - Dapat di-override ke tanggal pendaftaran (`?sort=registered_at` atau `?sort=created_at`, dengan `?direction=asc|desc`).
- **Multi-word Search**:
  - `?search=budi+agung` akan mencocokkan kurir bernama `"Budiono Hadi Agung"` (setiap kata dicocokkan secara case-insensitive terhadap nama, atau pencocokan kode kurir untuk pencarian 1 kata).
- **Filter Level**:
  - Mendukung format comma-separated (`?level=2,3`) maupun array (`?level[]=2&level[]=3`) untuk level 1–5.
- **Validasi Input Lengkap** melalui Form Request (`IndexCourierRequest`, `StoreCourierRequest`, `UpdateCourierRequest`).
- **Unit & Feature Tests** menggunakan PHPUnit.

---

## Struktur Tabel `couriers`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `bigint` (PK) | Primary key |
| `code` | `string(20)` (unique) | Kode unik kurir (auto-generate `KUR-XXXXXX` jika kosong) |
| `name` | `string` (indexed) | Nama lengkap kurir |
| `email` | `string` (unique) | Email aktif kurir |
| `phone` | `string(20)` (unique) | Nomor telepon / WhatsApp |
| `level` | `unsignedTinyInteger` (indexed) | Level kurir (`1` sampai `5`) |
| `vehicle_type` | `string(20)` | Jenis kendaraan (`motorcycle`, `car`, `van`, `bicycle`, `pickup`) |
| `license_plate` | `string(20)` (nullable) | Nomor polisi kendaraan |
| `area` | `string(100)` (nullable) | Area / zona pengiriman |
| `is_active` | `boolean` (indexed) | Status aktif kurir (default `true`) |
| `registered_at` | `timestamp` (indexed) | Tanggal didaftarkan (default waktu saat dibuat) |
| `created_at` / `updated_at` | `timestamp` | Timestamps Laravel |

---

## Instalasi & Menjalankan Project

```bash
# 1. Install dependencies
composer install

# 2. Salin file environment & generate app key
cp .env.example .env
php artisan key:generate

# 3. Jalankan migrasi & seeder (default menggunakan SQLite)
php artisan migrate --seed

# 4. Jalankan server lokal
php artisan serve
```

---

## Dokumentasi API

Base URL: `/api/couriers`

### 1. List Kurir (`GET /api/couriers`)

**Query Parameters:**
- `page` (int, optional): Halaman pagination.
- `per_page` (int, optional, 1–100, default `15`): Jumlah data per halaman.
- `sort` (string, optional, `name` | `registered_at` | `created_at`, default `name`): Kolom pengurutan.
- `direction` (string, optional, `asc` | `desc`): Arah pengurutan (default `asc` untuk `name`, `desc` untuk `registered_at`/`created_at`).
- `search` (string, optional): Pencarian nama multi-kata (contoh: `?search=budi+agung`).
- `level` (string/array, optional): Filter level 1–5 (contoh: `?level=2,3` atau `?level[]=2&level[]=3`).

**Contoh Request:**
```http
GET /api/couriers?search=budi+agung&level=2,3&sort=registered_at&direction=desc&per_page=10
```

### 2. Detail Kurir (`GET /api/couriers/{id}`)

Mengembalikan seluruh atribut data kurir.

### 3. Tambah Kurir (`POST /api/couriers`)

**Body JSON:**
```json
{
  "name": "Budiono Hadi Agung",
  "email": "budiono@example.com",
  "phone": "081234567890",
  "level": 3,
  "vehicle_type": "motorcycle",
  "license_plate": "B 1234 ABC",
  "area": "Jakarta Selatan",
  "is_active": true
}
```
> `code` bersifat opsional (akan dibuat otomatis jika tidak dikirim).

### 4. Update Kurir (`PUT/PATCH /api/couriers/{id}`)

Mendukung update penuh (`PUT`) maupun parsial (`PATCH`) dengan validasi unik yang mengabaikan ID kurir saat ini.

### 5. Hapus Kurir (`DELETE /api/couriers/{id}`)

Menghapus data kurir secara permanen dari database.

---

## Menjalankan Test & Code Formatter

```bash
# Menjalankan seluruh Unit & Feature tests
php artisan test

# Memeriksa code style (Laravel Pint)
./vendor/bin/pint --test

# Menjalankan Playwright E2E tests (pastikan sudah `npm install` & `npx playwright install chromium`)
npx playwright test
```
