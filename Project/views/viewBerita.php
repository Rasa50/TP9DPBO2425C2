<?php
include_once("KontrakViewBerita.php");
include_once("models/Berita.php");

class ViewBerita implements KontrakViewBerita {

    public function tampilBerita($data): string {
        $tbody = '';
        $no = 1;
        foreach ($data as $b) {
            $tbody .= '<tr>
                <td>'.$no++.'</td>
                <td>'.htmlspecialchars($b->getJudul()).'</td>
                <td>'.htmlspecialchars($b->getTanggal()).'</td>
                <td></td> 
                <td></td>
                <td></td>
                <td>
                    <a href="index.php?nav=berita&screen=edit&id='.$b->getId().'" class="btn btn-warning btn-sm">Edit</a>
                    <a href="index.php?nav=berita&screen=delete&id='.$b->getId().'" class="btn btn-danger btn-sm" onclick="return confirm(\'Hapus?\')">Hapus</a>
                </td>
            </tr>';
        }
        
        // Manipulasi Template Skin agar cocok buat Berita
        $template = file_get_contents(__DIR__ . '/../template/skin.html');
        
        // Ubah Judul
        $template = str_replace('Data Pembalap F1', 'Daftar Berita', $template);
        
        // Ubah Header Tabel
        $template = str_replace('<th>Tim</th>', '<th>Tanggal</th>', $template);
        $template = str_replace('<th>Negara</th>', '', $template);
        $template = str_replace('<th>Poin</th>', '', $template);
        $template = str_replace('<th>Menang</th>', '', $template);

        // Ubah Link Tombol Tambah
        $template = str_replace('index.php?screen=add', 'index.php?nav=berita&screen=add', $template);
        
        // Inject Data
        $template = str_replace('', $tbody, $template);
        $template = str_replace('Total:', 'Total Berita: ' . count($data), $template);
        
        return $template;
    }

    public function tampilFormBerita($data = null): string {
        $template = file_get_contents(__DIR__ . '/../template/form_berita.html');
        
        if ($data) {
            $template = str_replace('DATA_ACTION', 'edit', $template);
            $template = str_replace('DATA_ID', $data['id'], $template);
            $template = str_replace('DATA_JUDUL', htmlspecialchars($data['judul']), $template);
            $template = str_replace('DATA_ISI', htmlspecialchars($data['isi']), $template);
            $template = str_replace('DATA_TANGGAL', $data['tanggal'], $template);
        } else {
            $template = str_replace('DATA_ACTION', 'add', $template);
            $template = str_replace('DATA_ID', '', $template);
            $template = str_replace('DATA_JUDUL', '', $template);
            $template = str_replace('DATA_ISI', '', $template);
            $template = str_replace('DATA_TANGGAL', date('Y-m-d'), $template);
        }
        return $template;
    }
}
?>