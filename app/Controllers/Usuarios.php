<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Usuarios extends Controller
{
    public function perfil()
{
    $session = session();
    if (!$session->get('isLoggedIn')) {
        return redirect()->to(base_url('login'));
    }

    $db = \Config\Database::connect();
    $id_usuario = $session->get('id_usuario');

    $data['usuario'] = $db->table('usuarios')->where('id_usuario', $id_usuario)->get()->getRowArray();

    $data['citas'] = $db->table('reservas')
        ->select('reservas.*, servicios.nombre as servicio_nombre')
        ->join('servicios', 'servicios.id_servicio = reservas.id_servicio')
        ->where('id_usuario', $id_usuario)
        ->orderBy('fecha', 'ASC')
        ->get()->getResultArray();

    $data['favoritos'] = $db->table('favoritos_colores')
        ->join('colores', 'colores.id_color = favoritos_colores.id_color')
        ->where('id_usuario', $id_usuario)
        ->get()->getResultArray();

    $data['title'] = "Mi Perfil | Elegance Studio";

    echo view('templates/header', $data);
    echo view('perfil_view', $data);
    echo view('templates/footer');
}
}