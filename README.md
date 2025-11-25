# TP9DPBO2425C2

# Penjelasan Desain Program (Arsitektur MVP)

Aplikasi ini menggunakan pola desain MVP (Model-View-Presenter). Pola ini memisahkan kode menjadi 3 bagian utama agar rapi, mudah dikelola, dan scalable.

## The Model (models/)

Peran: "Si Pengelola Data".
Tugas: Berhubungan langsung dengan Database. Melakukan query SQL (SELECT, INSERT, UPDATE, DELETE).
Teknologi: Menggunakan PDO (PHP Data Objects). Ini lebih aman dari serangan SQL Injection dan lebih fleksibel dibanding MySQLi biasa.
Karakteristik: Model tidak tahu apa-apa soal HTML atau tampilan. Dia hanya menerima data dan mengembalikan array data.

## The View (views/)

Peran: "Si Penampil".
Tugas: Menampilkan data kepada user dalam bentuk HTML yang cantik.
Karakteristik: View bersifat pasif. Dia tidak punya logika bisnis. Dia hanya menerima data dari Presenter lalu menampilkannya. Khusus FormBerita.html, Saya menggunakan teknik Templating (mengganti placeholder DATA_JUDUL dengan teks asli).

## The Presenter (presenters/)

Peran: "Si Penghubung".
Tugas: Mengambil data dari Model, lalu memberikannya ke View. Dia juga mengatur logika tampilan (misalnya: membedakan tampilan Form Tambah vs Form Edit).
Karakteristik: Presenter adalah otak dari satu modul. Dia yang dipanggil oleh index.php untuk menyelesaikan tugas.

## The Router / Entry Point (index.php)

Peran: "Resepsionis".
Tugas: Menerima semua request dari browser user.
Logika:
Cek parameter ?nav=...: User mau ke Berita atau Pembalap?
Inisialisasi Koneksi: Jika Berita -> Buka PDO. Jika Pembalap -> Buka MySQLi.
Cek POST vs GET: Apakah user sedang mengirim data form atau cuma melihat halaman?

# Penjelasan Alur Program (Flowchart Logika)

## Skenario 1: User Membuka Menu Berita (Read)

User klik link "Data Berita" (index.php?nav=berita).
index.php mendeteksi nav=berita.
Membuat koneksi Database PDO.
Membuat object TabelBerita (Model).
Membuat object PresenterBerita (Presenter).
index.php memanggil $presenter->tampilkanBerita().
Presenter meminta data ke Model: $model->getAllBerita().
Model menjalankan SQL SELECT \* FROM berita, lalu mengembalikan data berupa Array.
Presenter memanggil file View views/BeritaList.php dan menyisipkan data Array tadi.
User melihat tabel daftar berita di layar browser.

## Skenario 2: User Menambah Berita Baru (Create - View Form)

User klik tombol "+ Tambah Berita" (index.php?nav=berita&aksi=tambah).
index.php mendeteksi parameter aksi=tambah.
index.php memanggil $presenter->viewForm().
Presenter membaca file template views/FormBerita.html.
Presenter membersihkan placeholder (mengganti DATA_JUDUL dengan string kosong "").
User melihat formulir kosong siap diisi.

## Skenario 3: User Menyimpan Data (Create - Action)

User mengisi form dan klik tombol Simpan.
Browser mengirim data via method POST ke index.php.
index.php mendeteksi adanya $_POST['action'].
index.php mengambil inputan ($judul, $isi, dll).
index.php memanggil $presenter->addBerita(...).
Presenter meneruskan data ke Model: $model->addBerita(...).
Model menjalankan SQL INSERT INTO ....
index.php melakukan Redirect (header("Location: ...")) kembali ke daftar berita agar data ter-refresh.
Kelebihan Desain Ini (Refactoring Result)
Hybrid Connection: Kita berhasil menjalankan dua driver database berbeda (MySQLi Legacy & PDO Modern) dalam satu aplikasi tanpa bentrok.
View Separation: HTML Form dipisah total dari PHP logic (menggunakan file_get_contents), sehingga kode PHP lebih bersih dari tag HTML.
Security: Penggunaan PDO Prepared Statement pada modul Berita membuat aplikasi kebal terhadap SQL Injection pada bagian tersebut.
