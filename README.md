# 📚 LiterasiKu

Aplikasi web sederhana untuk mencatat jurnal literasi siswa dan memudahkan guru memantau perkembangan literasi.

---

## ⚙️ **Instalasi Proyek**

### 🧩 1. Clone Repository

Clone project dari GitHub ke komputer kamu:

```bash
git clone https://github.com/Russell2530/LiterasiKu.git
```

> Ganti `username` dengan nama GitHub kamu.

Masuk ke folder proyek:

```bash
cd LiterasiKu
```

---

### 💾 2. Install Dependensi Laravel

Pastikan kamu sudah punya **Composer**, lalu jalankan:

```bash
composer install
```

---

### 🧰 3. Install Dependensi Frontend

Pastikan kamu sudah punya **Node.js**, lalu jalankan:

```bash
npm install
```

---

### ⚙️ 4. Buat File Konfigurasi `.env`

Salin file contoh `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Lalu buka file `.env`, ubah pengaturan database sesuai MySQL lokal kamu, contoh:

```
DB_DATABASE=Literasiku
DB_USERNAME=root
DB_PASSWORD=
```

---

### 🗃️ 5. Generate App Key

```bash
php artisan key:generate
```

---

### 🧱 6. Migrasi Database

Buat tabel-tabel ke database:

```bash
php artisan migrate
```

> Kalau kamu punya *seeder* untuk user guru/siswa, jalankan juga:

```bash
php artisan db:seed
```

---

### 🚀 7. Jalankan Server

Untuk backend:

```bash
php artisan serve
```

Untuk frontend (Vite):

```bash
npm run dev
```

Akses di browser:

```
http://127.0.0.1:8000
```

---

## 👥 **Akses Login**

Jika menggunakan seeder:

* **Guru**

  * Email: `guru@example.com`
  * Password: `password`
* **Siswa1**

  * Email: `siswa1@example.com`
  * Password: `password`
* **Siswa2**

  * Email: `siswa2@example.com`
  * Password: `password`

---

## 🧭 **Fitur Utama**

✅ Login dengan role (guru & siswa)
✅ CRUD jurnal literasi
✅ Dashboard guru untuk memantau seluruh siswa
✅ Dashboard siswa untuk menulis & mengedit jurnal sendiri
✅ Filter & pencarian jurnal

---

## 🧠 **Teknologi yang Digunakan**

* Laravel 12 (PHP Framework)
* MySQL (Database)
* TailwindCSS (Frontend)
* Vite (Bundler)
* GitHub (Version Control)

---

## 💡 **Cara Kontribusi**

1. Fork repository ini
2. Buat branch baru (`feature/fitur-baru`)
3. Commit perubahan kamu
4. Push ke GitHub dan buat pull request

---

## ✨ **Lisensi**

Proyek ini dibuat untuk keperluan pembelajaran dan pengembangan literasi digital di sekolah.
Lisensi: **Rapakaa License**