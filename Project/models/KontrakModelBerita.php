<?php
interface KontrakModelBerita {
    public function getAllBerita(): array;
    public function getBeritaById($id): ?array;
    public function addBerita($judul, $isi, $tanggal): void;
    public function updateBerita($id, $judul, $isi, $tanggal): void;
    public function deleteBerita($id): void;
}
?>