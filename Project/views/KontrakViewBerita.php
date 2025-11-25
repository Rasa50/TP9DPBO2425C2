<?php
interface KontrakViewBerita {
    public function tampilBerita($data): string;
    public function tampilFormBerita($data = null): string;
}
?>