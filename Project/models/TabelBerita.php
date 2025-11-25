<?php
include_once("KontrakModelBerita.php");

class TabelBerita implements KontrakModelBerita {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // --- READ (Ambil Semua Data) ---
    public function getAllBerita(): array
    {
        $sql = "SELECT * FROM berita";
        $stmt = $this->db->prepare($sql); 
        $stmt->execute();
        
        // Mengambil semua data
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- READ (Ambil Satu Data by ID) ---
    public function getBeritaById($id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM berita WHERE id = ?");
        $stmt->execute([$id]); 
        
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res : null;
    }

    // --- CREATE ---
    public function addBerita($judul, $isi, $tanggal): void {
        $stmt = $this->db->prepare("INSERT INTO berita (judul, isi, tanggal) VALUES (?, ?, ?)");
        $stmt->execute([$judul, $isi, $tanggal]);
    }

    // --- UPDATE ---
    public function updateBerita($id, $judul, $isi, $tanggal): void {
        $stmt = $this->db->prepare("UPDATE berita SET judul=?, isi=?, tanggal=? WHERE id=?");
        $stmt->execute([$judul, $isi, $tanggal, $id]);
    }

    // --- DELETE ---
    public function deleteBerita($id): void {
        $stmt = $this->db->prepare("DELETE FROM berita WHERE id = ?");
        $stmt->execute([$id]);
    }
}
?>