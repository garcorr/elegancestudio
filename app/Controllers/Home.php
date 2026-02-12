<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index() {
    $db = \Config\Database::connect();
    
    $query = $db->query("SELECT * FROM categorias");
    $data['categorias'] = $query->getResultArray();
    $data['title'] = 'Elegance Studio';

    return view('index', $data);
}


    public function sobre_nosotras()
    {
        $data['title'] = "Sobre Nosotras | Elegance Studio by Nuria Ros";
        
        echo view('templates/header', $data);
        echo view('sobre_nosotras');
        echo view('templates/footer');
    }
}