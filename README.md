# Aplikasi Manajemen Data Keluarga & Warga

Aplikasi web berbasis Laravel untuk mengelola data keluarga dan warga dengan fitur cetak Kartu Keluarga (KK) sesuai format resmi.

## 📋 Tentang Aplikasi

Aplikasi ini dibuat untuk memenuhi kebutuhan pencatatan dan pengelolaan data keluarga serta pencetakan Kartu Keluarga yang sesuai dengan format resmi di Indonesia.

## 🛠️ Teknologi yang Digunakan

- **Laravel 10** - PHP Framework
- **MySQL** - Database Management System
- **Bootstrap 5** - CSS Framework (via CDN)
- **PHP 8.1+** - Programming Language

## ✨ Fitur Utama

### 1. Manajemen Data Keluarga
- ✅ CRUD (Create, Read, Update, Delete) data keluarga
- ✅ Validasi nomor KK (minimal 16 digit, harus unik)
- ✅ Data lengkap sesuai format Kartu Keluarga resmi
- ✅ Tampilan daftar keluarga dengan informasi penting

### 2. Manajemen Data Warga
- ✅ CRUD data anggota keluarga
- ✅ Relasi dengan data keluarga (Foreign Key)
- ✅ Status hubungan dalam keluarga (Kepala Keluarga, Istri, Anak, dll)
- ✅ Data lengkap sesuai format Kartu Keluarga

### 3. Cetak Kartu Keluarga
- ✅ Tampilan print mirip dengan Kartu Keluarga asli
- ✅ Layout responsive untuk berbagai ukuran kertas
- ✅ Data terisi otomatis dari database
- ✅ Format sesuai dengan format resmi

## 📦 Instalasi

### Persyaratan
- PHP 8.1 atau lebih tinggi
- Composer
- MySQL 5.7+ atau MariaDB 10.3+
- XAMPP/WAMP/LAMP (opsional)

### Langkah-langkah Instalasi

1. **Clone Repository**
```bash
git clone https://github.com/Gilgamesh25/Website-Kartu-Keluarga-dan-Pencatatan-Warga.git
cd Website-Kartu-Keluarga-dan-Pencatatan-Warga
```

2. **Install Dependencies**
```bash
composer install
```

3. **Konfigurasi Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Atur Database di `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=KK
DB_USERNAME=root
DB_PASSWORD=
```

5. **Jalankan Migration**
```bash
php artisan migrate
```

Atau jika database sudah ada, gunakan:
```bash
php artisan migrate:fresh
```

6. **Jalankan Aplikasi**
```bash
php artisan serve
```

7. **Akses Aplikasi**
Buka browser dan kunjungi: `http://localhost:8000`

## 🚀 Penggunaan

### Menambah Data Keluarga
1. Klik menu **"Data Keluarga"**
2. Klik tombol **"Tambah Keluarga"**
3. Isi form dengan data keluarga lengkap
4. Pastikan **Nomor KK minimal 16 digit** dan unik
5. Klik **"Simpan"**

### Menambah Anggota Keluarga
1. Klik menu **"Data Warga"**
2. Klik tombol **"Tambah Warga"**
3. Pilih keluarga dari dropdown
4. Isi data anggota keluarga lengkap
5. Pilih hubungan dalam keluarga
6. Klik **"Simpan"**

### Cetak Kartu Keluarga
1. Buka menu **"Data Keluarga"**
2. Klik tombol **"Cetak KK"** pada keluarga yang ingin dicetak
3. Halaman print akan terbuka
4. Klik tombol **"Cetak"** di pojok kanan atas
5. Pilih printer atau save as PDF

## 📊 Struktur Database

### Tabel `families`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary Key |
| nomor_kk | varchar(20) | Nomor Kartu Keluarga (Unique, Min 16 digit) |
| alamat | text | Alamat lengkap |
| rt | varchar(3) | Rukun Tetangga |
| rw | varchar(3) | Rukun Warga |
| kelurahan_desa | varchar(50) | Kelurahan/Desa |
| kecamatan | varchar(50) | Kecamatan |
| kabupaten_kota | varchar(50) | Kabupaten/Kota |
| provinsi | varchar(50) | Provinsi |
| kode_pos | varchar(5) | Kode Pos |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |

### Tabel `citizens`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary Key |
| family_id | bigint | Foreign Key ke families |
| nomor_induk | varchar(16) | NIK (Unique) |
| nama_lengkap | varchar(100) | Nama lengkap |
| hubungan_keluarga | varchar(20) | Hubungan dalam keluarga |
| jenis_kelamin | enum('L','P') | Laki-laki/Perempuan |
| tempat_lahir | varchar(50) | Tempat lahir |
| tanggal_lahir | date | Tanggal lahir |
| agama | varchar(20) | Agama |
| pendidikan | varchar(50) | Pendidikan |
| pekerjaan | varchar(50) | Pekerjaan |
| status_perkawinan | varchar(20) | Status perkawinan |
| kewarganegaraan | varchar(3) | WNI/WNA |
| nomor_paspor | varchar(20) | Nomor Paspor |
| nomor_kitas | varchar(20) | Nomor KITAS |
| nama_ayah | varchar(100) | Nama Ayah |
| nama_ibu | varchar(100) | Nama Ibu |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |

## 📁 Struktur Project

```
KK/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── FamilyController.php
│   │       └── CitizenController.php
│   └── Models/
│       ├── Family.php
│       └── Citizen.php
├── database/
│   ├── migrations/
│   │   ├── 2025_10_27_065727_create_families_table.php
│   │   └── 2025_10_27_065728_create_citizens_table.php
│   └── setup.sql
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── families/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── show.blade.php
│       │   └── print.blade.php
│       └── citizens/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
├── routes/
│   └── web.php
└── README.md
```

## 🔧 Konfigurasi Tambahan

### Mengubah Database Name
Edit file `.env`:
```env
DB_DATABASE=KK
```

### Import SQL Manual
Jika migration bermasalah, import file `database/setup.sql` langsung melalui phpMyAdmin:
1. Buka phpMyAdmin
2. Pilih database `KK`
3. Klik tab "Import"
4. Pilih file `database/setup.sql`
5. Klik "Go"

## ⚠️ Troubleshooting

### Error Tablespace MySQL
Jika muncul error `Tablespace for table exists`:
1. Hapus file `ibdata1` di folder MySQL data
2. Restart MySQL service
3. Jalankan: `php artisan migrate:fresh`

### Error Foreign Key
Pastikan tabel `families` dibuat sebelum tabel `citizens`. Migration sudah diurutkan dengan benar.

### Error Permission
Pastikan folder `storage` dan `bootstrap/cache` memiliki permission write:
```bash
chmod -R 775 storage bootstrap/cache
```

## 📝 Catatan Penting

- Nomor KK **harus unik** dan **minimal 16 digit**
- NIK (Nomor Induk Kependudukan) harus unik
- Hapus anggota keluarga akan otomatis menghapus data terkait (CASCADE)
- Format print Kartu Keluarga sesuai dengan format resmi Indonesia

## 👥 Kontribusi

Silakan fork repository ini dan submit pull request untuk perbaikan atau fitur baru.

## 📄 License

Proyek ini dibuat untuk keperluan tugas teknis.

## 👨‍💻 Author

- **Gilgamesh25**
- GitHub: [@Gilgamesh25](https://github.com/Gilgamesh25)

## 🙏 Acknowledgments

- Laravel Framework
- Bootstrap Community
- Indonesian Family Card Format Reference

---

**Status**: ✅ Production Ready  
**Version**: 1.0.0  
**Last Updated**: October 2025
