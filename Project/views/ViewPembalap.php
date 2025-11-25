<?php

include_once ("KontrakView.php");
include_once ("models/Pembalap.php");

class ViewPembalap implements KontrakView{

    public function __construct(){}

    // Method untuk menampilkan daftar pembalap
    public function tampilPembalap($listPembalap): string {
        $tbody = '';
        $no = 1;
        foreach($listPembalap as $pembalap){
            $tbody .= '<tr>';
            $tbody .= '<td class="col-id">'. $no .'</td>';
            $tbody .= '<td>'. htmlspecialchars($pembalap->getNama()) .'</td>';
            $tbody .= '<td>'. htmlspecialchars($pembalap->getTim()) .'</td>';
            $tbody .= '<td>'. htmlspecialchars($pembalap->getNegara()) .'</td>';
            $tbody .= '<td>'. htmlspecialchars($pembalap->getPoinMusim()) .'</td>';
            $tbody .= '<td>'. htmlspecialchars($pembalap->getJumlahMenang()) .'</td>';
            
            $tbody .= '<td class="col-actions">
                        <a href="index.php?screen=edit&id='. $pembalap->getId() .'" class="btn btn-edit">Edit</a>
                        
                        <!-- Ubah Button jadi Link (a href) -->
                        <!-- Tambahkan onclick confirm biar gak salah hapus -->
                        <a href="index.php?screen=delete&id='. $pembalap->getId() .'" 
                           class="btn btn-delete"
                           onclick="return confirm(\'Apakah Anda yakin ingin menghapus data ini?\')">
                           Hapus
                        </a>
                      </td>';

            $tbody .= '</tr>';
            $no++;
        }
        $templatePath = __DIR__ . '/../template/skin.html';
        $template = '';
        if (file_exists($templatePath)) {
            $template = file_get_contents($templatePath);
            $template = str_replace('<!-- PHP will inject rows here -->', $tbody, $template);
            $total = count($listPembalap);
            $template = str_replace('Total:', 'Total: ' . $total, $template);
            return $template;
        }
        return $tbody;
    }


public function tampilFormPembalap($data = null): string {
    $template = file_get_contents(__DIR__ . '/../template/form.html');

    if ($data) {
        // --- MODE EDIT ---
        $template = str_replace('DATA_ACTION', 'edit', $template);
        $template = str_replace('DATA_ID', $data['id'], $template);
        $template = str_replace('DATA_NAMA', htmlspecialchars($data['nama']), $template);
        $template = str_replace('DATA_TIM', htmlspecialchars($data['tim']), $template);
        $template = str_replace('DATA_NEGARA', htmlspecialchars($data['negara']), $template);
        $template = str_replace('DATA_POIN', $data['poinMusim'], $template);
        $template = str_replace('DATA_MENANG', $data['jumlahMenang'], $template);
    } else {
        // --- MODE ADD  ---
        $template = str_replace('DATA_ACTION', 'add', $template);
        $template = str_replace('DATA_ID', '', $template);
        $template = str_replace('DATA_NAMA', '', $template);
        $template = str_replace('DATA_TIM', '', $template);
        $template = str_replace('DATA_NEGARA', '', $template);
        $template = str_replace('DATA_POIN', '0', $template);
        $template = str_replace('DATA_MENANG', '0', $template);
    }

    return $template;
}
}
?>