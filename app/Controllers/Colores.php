<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Colores extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();
        $query = $db->table('colores')->get();
        
        $data = [
            'title' => 'Catálogo de Colores | Elegance Studio',
            'colores' => $query->getResultArray()
        ];

        echo view('templates/header', $data);
        echo view('colores_view', $data);
        echo view('templates/footer');
    }
}