<?php
interface KontrakPresenterBerita {
    public function tampilkanBerita();
    public function tampilkanFormBerita($id = null);
    public function tambahBerita($judul, $isi, $tanggal);
    public function ubahBerita($id, $judul, $isi, $tanggal);
    public function hapusBerita($id);
}
?>