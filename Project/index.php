<?php

// --- MODULE PEMBALAP  ---
include_once("models/TabelPembalap.php");
include_once("views/ViewPembalap.php");
include_once("presenters/PresenterPembalap.php");

// --- MODULE BERITA ---
include_once("models/TabelBerita.php");
include_once("presenters/PresenterBerita.php");


// NAVIGASI
$nav = isset($_GET['nav']) ? $_GET['nav'] : 'pembalap';

// Tampilkan Menu
echo '<div style="padding: 15px; background: #f8f9fa; border-bottom: 1px solid #ddd; margin-bottom: 20px; font-family: sans-serif;">
        <strong>MENU APLIKASI:</strong> 
        <a href="index.php?nav=pembalap" style="margin-right: 15px; text-decoration: none;">🏁 Data Pembalap</a>
        <a href="index.php?nav=berita" style="text-decoration: none;">📰 Data Berita</a>
      </div>';


// ============================================================================
// AREA LOGIKA BERITA 
// ============================================================================
if ($nav == 'berita') {
    
    // 1. SETUP KONEKSI PDO
    $host = 'localhost';
    $dbName = 'mvp_db';
    $user = 'root';
    $pass = '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbName", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e) {
        die("Koneksi Database Gagal: " . $e->getMessage());
    }

    // 2. INISIALISASI MVP
    $tabelBerita = new TabelBerita($pdo); // Kirim koneksi PDO
    $presenter = new PresenterBerita($tabelBerita);

    // 3. HANDLE POST REQUEST (Simpan Data)
    if (isset($_POST['action'])) {
        
        $judul = $_POST['judul'] ?? '';
        $isi = $_POST['isi'] ?? '';
        $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
        $id = $_POST['id'] ?? null;

        // Panggil method sesuai nama di PresenterBerita.php
        if ($_POST['action'] == 'add') {
            $presenter->addBerita($judul, $isi, $tanggal);
        } else if ($_POST['action'] == 'update') {
            $presenter->updateBerita($id, $judul, $isi, $tanggal);
        }
        
        // Redirect
        header("Location: index.php?nav=berita");
        exit();
    }

    // 4. HANDLE GET REQUEST (Tampil Form/Hapus)
    $aksi = $_GET['aksi'] ?? ''; 
    $id = $_GET['id'] ?? null;

    if ($aksi == 'tambah') {
        $presenter->viewForm(); // Form Tambah
    } 
    else if ($aksi == 'edit' && $id) {
        $presenter->viewForm($id); // Form Edit
    } 
    else if ($aksi == 'hapus' && $id) {
        $presenter->deleteBerita($id); // Hapus
        header("Location: index.php?nav=berita");
        exit();
    } 
    else {
        // Default: Tampilkan List
        $presenter->tampilkanBerita(); 
    }

} 
// ============================================================================
// AREA LOGIKA PEMBALAP
// ============================================================================
else {
    
    // Constructor
    $tabelPembalap = new TabelPembalap('localhost', 'mvp_db', 'root', '');
    $viewPembalap = new ViewPembalap();
    $presenter = new PresenterPembalap($tabelPembalap, $viewPembalap);

    // --- HANDLE POST PEMBALAP ---
    if (isset($_POST['action'])) {
        $nama = $_POST['nama'] ?? '';
        $tim = $_POST['tim'] ?? '';
        $negara = $_POST['negara'] ?? '';
        $poinMusim = $_POST['poinMusim'] ?? 0;
        $jumlahMenang = $_POST['jumlahMenang'] ?? 0;
        $id = $_POST['id'] ?? null;

        if ($_POST['action'] == 'add') {
            $presenter->tambahPembalap($nama, $tim, $negara, $poinMusim, $jumlahMenang);
        } 
        else if ($_POST['action'] == 'edit') {
            $presenter->ubahPembalap($id, $nama, $tim, $negara, $poinMusim, $jumlahMenang);
        }

        header("Location: index.php?nav=pembalap");
        exit();
    }

    // --- HANDLE GET PEMBALAP ---
    if (isset($_GET['screen'])) {
        $screen = $_GET['screen'];
        $id = $_GET['id'] ?? null;

        if ($screen == 'add') echo $presenter->tampilkanFormPembalap();
        else if ($screen == 'edit' && $id) echo $presenter->tampilkanFormPembalap($id);
        else if ($screen == 'delete' && $id) {
            $presenter->hapusPembalap($id);
            header("Location: index.php?nav=pembalap");
            exit();
        }
    } 
    else {
        echo $presenter->tampilkanPembalap();
    }
}
?>