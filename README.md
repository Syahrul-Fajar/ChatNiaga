# ChatNiagaAI

ChatNiagaAI adalah aplikasi berbasis Laravel. Panduan ini akan membantu Anda menyiapkan proyek di mesin lokal Anda.

## Prasyarat

Sebelum memulai, pastikan Anda telah menginstal hal-hal berikut di sistem Anda:
- [PHP](https://www.php.net/) (lihat `composer.json` untuk persyaratan versi)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) & NPM
- [Git](https://git-scm.com/)
- Lingkungan server lokal seperti [Laragon](https://laragon.org/) (direkomendasikan untuk Windows), XAMPP, atau Docker.

## Langkah Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek:

### 1. Kloning Repositori

```bash
git clone https://github.com/Syahrul-Fajar/ChatNiaga.git
cd ChatNiaga
```

### 2. Instal Dependensi

Instal dependensi PHP menggunakan Composer:

```bash
composer install
```

Instal dependensi JavaScript menggunakan NPM:

```bash
npm install
```

### 3. Konfigurasi Lingkungan

Salin file lingkungan contoh untuk membuat file `.env` lokal Anda:

```bash
cp .env.example .env
```

Buka file `.env` di editor teks Anda dan konfigurasikan pengaturan basis data dan lingkungan lainnya Variabel:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_Anda
DB_USERNAME=pengguna_database_Anda
DB_PASSWORD=kata_sandi_database_Anda
```

### 4. Hasilkan Kunci Aplikasi

Hasilkan kunci aplikasi Laravel:

```bash
php artisan key:generate
```

### 5. Jalankan Migrasi

Jalankan migrasi baru untuk mengatur struktur database dan mengisi data default (jika ada):

```bash
php artisan migrate:fresh --seed
```
*Catatan: Pastikan server database Anda berjalan dan database ada.*

### 6. Kompilasi Aset

Bangun aset frontend:

```bash
npm run dev
# Atau untuk produksi:

# npm run Membangun

```

### 7. Menjalankan Aplikasi

Jika Anda tidak menggunakan virtual host otomatis Laragon/XAMPP, Anda dapat menjalankan aplikasi menggunakan Artisan:

```bash
php artisan serve
```

Aplikasi sekarang seharusnya dapat diakses di `http://localhost:8000`.
