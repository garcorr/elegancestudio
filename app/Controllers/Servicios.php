<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Servicios extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();

        $query = $db->table('servicios')->get();
        
        $data = [
            'title' => 'Nuestros Servicios | Elegance Studio',
            'servicios' => $query->getResultArray()
        ];
        
        echo view('templates/header', $data);
        echo view('servicios_view', $data);
        echo view('templates/footer');
    }
}