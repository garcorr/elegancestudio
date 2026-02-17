<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Favoritos extends Controller
{
    public function guardar($id_color)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();
        $id_usuario = $session->get('id_usuario');

        $existe = $db->table('favoritos_colores')
                     ->where('id_usuario', $id_usuario)
                     ->where('id_color', $id_color)
                     ->get()->getRow();

        if (!$existe) {
            $db->table('favoritos_colores')->insert([
                'id_usuario' => $id_usuario,
                'id_color'   => $id_color
            ]);
            return redirect()->back()->with('msg', '¡Color guardado en tu perfil!');
        } else {
            return redirect()->back()->with('msg', 'Este color ya está en tus favoritos.');
        }
    }
    public function eliminar($id_fav)
{
    $session = session();
    $db = \Config\Database::connect();
    $id_usuario = $session->get('id_usuario');

    $db->table('favoritos_colores')
       ->where('id_fav', $id_fav)
       ->where('id_usuario', $id_usuario)
       ->delete();
    return redirect()->to(base_url('perfil'))->with('msg', 'Color eliminado correctamente.');
}
}