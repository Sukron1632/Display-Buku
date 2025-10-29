# 📚 Sistem Perpustakaan Digital

Sistem manajemen perpustakaan digital berbasis web yang dibangun menggunakan PHP, MySQL, dan PDO. Aplikasi ini memungkinkan pengguna untuk mengelola koleksi buku, memberikan like, dan menambahkan komentar.

## 🎯 Fitur Utama

### 👤 Untuk Pengguna Biasa (User)

#### 1. **Autentikasi**

- **Register**: Pendaftaran akun baru
  ```php
  // File: auth/register.php
  // Password di-hash menggunakan password_hash() untuk keamanan
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
  ```
- **Login**: Masuk dengan email dan password
  ```php
  // File: auth/login.php
  // Validasi kredensial dengan password_verify()
  if ($user && password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['user_id'];
      $_SESSION['role'] = $user['role'];
  }
  ```

#### 2. **Beranda (Daftar Buku)**

- Melihat semua buku yang tersedia dalam bentuk grid cards
- **Pagination**: Menampilkan 8 buku per halaman (2 baris × 4 kolom)
- Informasi yang ditampilkan:
  - Cover buku (gambar)
  - Judul, penulis, tahun terbit
  - Nama uploader
  - Jumlah likes
  - Status like (sudah di-like atau belum)

```php
// File: pages/index.php
// Query dengan JOIN untuk mengambil data buku + info likes
$stmt = $conn->prepare("
    SELECT b.*, u.name as uploader_name,
           COUNT(l.like_id) as like_count,
           EXISTS(SELECT 1 FROM likes WHERE book_id = b.book_id AND user_id = :uid) as is_liked
    FROM books b
    LEFT JOIN users u ON b.user_id = u.user_id
    LEFT JOIN likes l ON b.book_id = l.book_id
    GROUP BY b.book_id
    LIMIT :limit OFFSET :offset
");
```

#### 3. **Detail Buku**

- Melihat informasi lengkap buku
- Cover buku dalam ukuran besar
- Deskripsi lengkap buku
- Tombol like/unlike
- **Sistem Komentar**:
  - Membaca semua komentar
  - Menambahkan komentar baru

```php
// File: pages/book_detail.php
// Form untuk menambahkan komentar
<form action="../actions/add_comment.php" method="POST">
    <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
    <textarea name="comment_text" required></textarea>
    <button type="submit">Kirim Komentar</button>
</form>
```

#### 4. **Like/Unlike Buku**

- Menyukai buku dengan klik tombol ❤️
- Tombol berubah warna jika sudah di-like
- Jumlah like ditampilkan secara real-time

```php
// File: actions/like_book.php
// Toggle like: jika sudah like -> unlike, jika belum -> like
$check = $conn->prepare("SELECT * FROM likes WHERE book_id = ? AND user_id = ?");
if ($check->rowCount() > 0) {
    // Unlike
    $stmt = $conn->prepare("DELETE FROM likes WHERE book_id = ? AND user_id = ?");
} else {
    // Like
    $stmt = $conn->prepare("INSERT INTO likes (book_id, user_id) VALUES (?, ?)");
}
```

#### 5. **Buku yang Disukai**

- Halaman khusus menampilkan semua buku yang sudah di-like
- Dengan pagination 8 buku per halaman
- Dapat langsung unlike dari halaman ini

```php
// File: pages/liked_books.php
// Ambil hanya buku yang sudah di-like oleh user
$stmt = $conn->prepare("
    SELECT b.*, COUNT(l2.like_id) as like_count
    FROM books b
    JOIN likes l ON b.book_id = l.book_id AND l.user_id = :uid
    LEFT JOIN likes l2 ON b.book_id = l2.book_id
    GROUP BY b.book_id
");
```

---

### 👨‍💼 Untuk Admin

#### 1. **Kelola Buku**

- **Melihat Semua Buku**: Tabel dengan pagination 5 buku per halaman
- **Tambah Buku Baru**:
  - Upload cover buku (gambar)
  - Input judul, penulis, tahun terbit, deskripsi
  - Gambar disimpan dalam database sebagai BLOB

```php
// File: admin/add_book.php
// Upload gambar dan simpan sebagai BLOB
$imageData = file_get_contents($_FILES['cover_image']['tmp_name']);
$imageType = $_FILES['cover_image']['type'];

$stmt = $conn->prepare("
    INSERT INTO books (title, author, published_year, description,
                      cover_image, image_type, user_id)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([$title, $author, $year, $description,
                $imageData, $imageType, $_SESSION['user_id']]);
```

- **Edit Buku**: Mengubah informasi buku yang sudah ada
- **Hapus Buku**: Menghapus buku dari sistem (dengan konfirmasi)

```php
// File: actions/delete_book.php
// Hapus dengan prepared statement untuk keamanan
$stmt = $conn->prepare("DELETE FROM books WHERE book_id = ?");
$stmt->execute([$book_id]);
```

#### 2. **Kelola User**

- **Melihat Semua User**: Tabel berisi semua pengguna terdaftar
- **Detail User**:
  - Informasi profil lengkap
  - Statistik: jumlah buku yang di-upload, jumlah likes, jumlah komentar
  - Daftar buku yang di-upload user tersebut

```php
// File: admin/user_detail.php
// Statistik aktivitas user
$statsStmt = $conn->prepare("
    SELECT
        COUNT(DISTINCT b.book_id) as books_uploaded,
        COUNT(DISTINCT l.like_id) as total_likes,
        COUNT(DISTINCT c.comment_id) as total_comments
    FROM users u
    LEFT JOIN books b ON u.user_id = b.user_id
    LEFT JOIN likes l ON u.user_id = l.user_id
    LEFT JOIN comments c ON u.user_id = c.user_id
    WHERE u.user_id = ?
");
```

- **Tambah User Baru**: Admin dapat membuat akun user baru
- **Edit User**: Mengubah nama, email, atau role user
- **Hapus User**: Menghapus user dari sistem (tidak bisa hapus diri sendiri)

#### 3. **Proteksi Role**

Semua halaman admin dilindungi dengan cek role:

```php
// File: admin/manage_books.php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}
```

---

## 🗂️ Struktur Database

### Tabel `users`

```sql
user_id (PK, AUTO_INCREMENT)
name (VARCHAR)
email (VARCHAR, UNIQUE)
password (VARCHAR) -- Password di-hash
role (ENUM: 'admin', 'user') -- Default: 'user'
created_at (TIMESTAMP)
```

### Tabel `books`

```sql
book_id (PK, AUTO_INCREMENT)
title (VARCHAR)
author (VARCHAR)
published_year (INT)
description (TEXT)
cover_image (LONGBLOB) -- Gambar disimpan sebagai binary
image_type (VARCHAR) -- MIME type (image/jpeg, image/png)
user_id (FK -> users)
created_at (TIMESTAMP)
```

### Tabel `likes`

```sql
like_id (PK, AUTO_INCREMENT)
book_id (FK -> books)
user_id (FK -> users)
created_at (TIMESTAMP)
UNIQUE(book_id, user_id) -- Satu user hanya bisa like 1x per buku
```

### Tabel `comments`

```sql
comment_id (PK, AUTO_INCREMENT)
book_id (FK -> books)
user_id (FK -> users)
comment_text (TEXT)
created_at (TIMESTAMP)
```

---

## 📁 Struktur Folder

```
Perpustakaan/
├── actions/              # Script pemrosesan form
│   ├── add_comment.php   # Tambah komentar
│   ├── like_book.php     # Toggle like/unlike
│   ├── delete_book.php   # Hapus buku
│   ├── delete_user.php   # Hapus user
│   └── ...
├── admin/                # Halaman khusus admin
│   ├── manage_books.php  # Kelola buku
│   ├── manage_users.php  # Kelola user
│   ├── add_book.php      # Form tambah buku
│   └── ...
├── auth/                 # Autentikasi
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── config/
│   └── database.php      # Koneksi database PDO
├── includes/             # Komponen reusable
│   ├── header.php        # Header + session check
│   ├── footer.php
│   ├── navbar_admin.php
│   └── navbar_user.php
├── pages/                # Halaman user
│   ├── index.php         # Beranda (daftar buku)
│   ├── book_detail.php   # Detail buku + komentar
│   └── liked_books.php   # Buku yang disukai
├── assets/
│   └── style.css         # CSS styling
└── db_buku_sederhana.sql # Database schema
```

---

## 🚀 Cara Instalasi

### 1. **Persiapan Environment**

- Install **XAMPP**, **Laragon**, atau server lokal lainnya
- Pastikan **Apache** dan **MySQL** berjalan

### 2. **Setup Database**

```sql
1. Buka phpMyAdmin
2. Buat database baru: db_buku_sederhana
3. Import file: db_buku_sederhana.sql
```

### 3. **Konfigurasi Database**

Edit file `config/database.php` sesuai environment Anda:

```php
$host = 'localhost';
$dbname = 'db_buku_sederhana';
$username = 'root';      // Sesuaikan dengan username MySQL
$password = '';          // Sesuaikan dengan password MySQL
```

### 4. **Generate Admin (Opsional)**

Jika perlu membuat akun admin secara manual:

```bash
Akses: http://localhost/Perpustakaan/generate_admin.php
```

### 5. **Akses Aplikasi**

```
Beranda: http://localhost/Perpustakaan/
Login: http://localhost/Perpustakaan/auth/login.php
Register: http://localhost/Perpustakaan/auth/register.php
```

---

## 🔐 Keamanan

### 1. **Password Hashing**

```php
// Registrasi: hash password
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Login: verifikasi password
if (password_verify($password, $user['password'])) {
    // Login berhasil
}
```

### 2. **Prepared Statements (SQL Injection Prevention)**

```php
// BENAR ✅
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

// SALAH ❌
$query = "SELECT * FROM users WHERE email = '$email'"; // Rentan SQL Injection!
```

### 3. **Session Management**

```php
// File: includes/header.php
// Cek autentikasi di setiap halaman
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
```

### 4. **XSS Prevention**

```php
// Selalu gunakan htmlspecialchars() saat menampilkan data user
<?= htmlspecialchars($book['title']) ?>
```

---

## 🎨 Fitur Teknis

### 1. **Pagination**

Membagi data menjadi halaman-halaman kecil untuk performa optimal:

```php
$perPage = 8;  // Jumlah item per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
```

### 2. **Image Handling**

Gambar disimpan sebagai BLOB di database:

```php
// Upload
$imageData = file_get_contents($_FILES['cover_image']['tmp_name']);
$imageType = $_FILES['cover_image']['type'];

// Display
<img src="data:<?= $imageType ?>;base64,<?= base64_encode($imageData) ?>" />
```

### 3. **JOIN Queries**

Menggunakan JOIN untuk mengambil data dari multiple tables:

```php
SELECT b.*, u.name as uploader_name, COUNT(l.like_id) as like_count
FROM books b
LEFT JOIN users u ON b.user_id = u.user_id
LEFT JOIN likes l ON b.book_id = l.book_id
GROUP BY b.book_id
```

---

## 📝 Cara Menggunakan

### **Sebagai User Biasa:**

1. **Register** akun baru di halaman register
2. **Login** dengan email dan password
3. **Jelajahi buku** di halaman beranda
4. **Klik "Lihat Detail"** untuk membaca deskripsi lengkap
5. **Like buku** dengan klik tombol ❤️
6. **Tambah komentar** di halaman detail buku
7. **Lihat koleksi** buku yang disukai di menu "Buku Disukai"

### **Sebagai Admin:**

1. **Login** dengan akun admin
2. **Kelola Buku**:
   - Klik "Kelola Buku" di navbar
   - Tambah buku baru dengan klik "Tambah Buku Baru"
   - Upload cover, isi form, submit
   - Edit/hapus buku yang ada
3. **Kelola User**:
   - Klik "Kelola User" di navbar
   - Lihat statistik dan detail user
   - Tambah, edit, atau hapus user
4. **Logout** setelah selesai

---

## 🛠️ Troubleshooting

### Error: "Connection failed"

- Cek apakah MySQL sudah running
- Cek konfigurasi di `config/database.php`
- Pastikan database sudah di-import

### Error: "Session already started"

- Sudah ditangani dengan cek `session_status()` di `header.php`

### Gambar tidak muncul

- Pastikan file yang di-upload adalah gambar valid (JPG, PNG, GIF)
- Cek tipe MIME di database
- Pastikan ukuran file tidak melebihi `upload_max_filesize` di php.ini

### Tidak bisa login

- Pastikan email dan password benar
- Password disimpan dalam bentuk hash, tidak bisa dilihat langsung
- Gunakan `generate_admin.php` untuk membuat admin baru

---

## 📌 Credit & License

Dibuat untuk keperluan pembelajaran sistem manajemen perpustakaan digital menggunakan PHP Native dan MySQL.

**Tech Stack:**

- PHP 7.4+
- MySQL/MariaDB
- PDO (PHP Data Objects)
- HTML5, CSS3
- Session Management

**Developed by:** [Your Name]  
**Last Updated:** October 2025

---

## 📧 Support

Jika ada pertanyaan atau issue, silakan hubungi developer atau buat issue di repository ini.

**Happy Coding! 📚✨**
