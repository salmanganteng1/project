# SISTEM PENDUKUNG KEPUTUSAN PEMILIHAN CAFÉ DI KOTA SELONG
## Metode SMART + Pembobotan ROC (CodeIgniter 4)

Aplikasi web SPK untuk merekomendasikan café terbaik di Kota Selong berdasarkan kriteria penilaian menggunakan metode SMART dan pembobotan Rank Order Centroid (ROC).

## Teknologi
- CodeIgniter 4
- PHP 8+
- MySQL
- Bootstrap 5

## Fitur Utama
- Login/logout admin dengan session.
- Dashboard statistik data.
- CRUD Café.
- CRUD Kriteria (benefit/cost + prioritas ROC).
- Input penilaian alternatif.
- Hitung bobot ROC otomatis.
- Proses SMART (normalisasi, utility, nilai akhir).
- Ranking dan rekomendasi café terbaik.

## Struktur Utama
- `app/Controllers`: Auth, Dashboard, Cafe, Kriteria, Penilaian, Perhitungan.
- `app/Models`: UserModel, CafeModel, KriteriaModel, PenilaianModel, HasilModel.
- `app/Services`: RocService, SmartService.
- `app/Views`: Login, dashboard, CRUD, penilaian, hasil ranking.
- `app/Database/Migrations`: migrasi tabel.
- `app/Database/Seeds`: data contoh.
- `database/schema.sql`: SQL manual.

## Cara Menjalankan
1. Install dependensi CI4 (jika belum ada):
   ```bash
   composer install
   ```
2. Buat database MySQL, lalu set `.env`:
   ```dotenv
   database.default.hostname = localhost
   database.default.database = spk_cafe_selong
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   ```
3. Jalankan migration dan seeder:
   ```bash
   php spark migrate
   php spark db:seed SampleSeeder
   ```
4. Jalankan server:
   ```bash
   npm run dev
   ```
   Script ini akan menjalankan `php spark serve` jika dependensi CodeIgniter sudah tersedia. Jika `vendor/` belum ada, script tetap menyalakan server bantuan yang menampilkan panduan setup lokal.
5. Login admin:
   - username: `admin`
   - password: `admin123`

## Catatan Logika Metode
- **ROC**: bobot dihitung dari prioritas kriteria.
- **SMART**:
  - Benefit: `nilai / max`
  - Cost: `min / nilai`
  - Utility: `normalisasi * bobot`
  - Nilai akhir: jumlah seluruh utility.
