<?php
class Berita {
    private $id, $judul, $isi, $tanggal;
    public function __construct($id, $judul, $isi, $tanggal) {
        $this->id = $id; 
        $this->judul = $judul; 
        $this->isi = $isi; 
        $this->tanggal = $tanggal;
    }
    public function getId() { return $this->id; }
    public function getJudul() { return $this->judul; }
    public function getIsi() { return $this->isi; }
    public function getTanggal() { return $this->tanggal; }
}
?>