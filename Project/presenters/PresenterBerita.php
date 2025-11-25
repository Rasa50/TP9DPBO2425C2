<?php

class PresenterBerita
{
    private $model;

    public function __construct($model)
    {
        $this->model = $model;
    }

    public function tampilkanBerita()
    {
        $daftarBerita = $this->model->getAllBerita();
        include 'views/BeritaList.php'; 
    }

    public function viewForm($id = null)
    {
        // Setup data default
        $data = ['action' => 'add', 'id' => '', 'judul' => '', 'tanggal' => date('Y-m-d'), 'isi' => ''];

        if ($id) {
            $berita = $this->model->getBeritaById($id);
            if ($berita) {
                $data = [
                    'action' => 'update', 
                    'id' => $berita['id'],
                    'judul' => $berita['judul'],
                    'tanggal' => $berita['tanggal'],
                    'isi' => $berita['isi']
                ];
            }
        }
        
        $template = file_get_contents('template/FormBerita.html'); 

        $html = str_replace('DATA_ACTION', $data['action'], $template);
        $html = str_replace('DATA_ID', $data['id'], $html);
        $html = str_replace('DATA_JUDUL', $data['judul'], $html);
        $html = str_replace('DATA_TANGGAL', $data['tanggal'], $html);
        $html = str_replace('DATA_ISI', $data['isi'], $html);

        echo $html;
    }

    // Jembatan ke Model untuk CRUD
    public function addBerita($j, $i, $t) { $this->model->addBerita($j, $i, $t); }
    public function updateBerita($id, $j, $i, $t) { $this->model->updateBerita($id, $j, $i, $t); }
    public function deleteBerita($id) { $this->model->deleteBerita($id); }
}