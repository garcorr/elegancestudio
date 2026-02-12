<?php

namespace App\Controllers;

class Contacto extends BaseController
{
    public function index()
    {
        $data['title'] = 'Contacto | Elegance Studio';
        echo view('templates/header', $data);
        echo view('contacto_view'); 
        echo view('templates/footer');
    }

    public function enviar()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            return $this->response->setJSON([
                'status' => 'success',
                'msg'    => '¡Gracias! Hemos recibido tu mensaje correctamente.'
            ]);
        }
        
        return redirect()->to(base_url('contacto'))->with('msg', 'Mensaje enviado');
    }
}