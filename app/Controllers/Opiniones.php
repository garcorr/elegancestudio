<?php
namespace App\Controllers;
use CodeIgniter\Controller;

class Opiniones extends Controller {

    public function index() {
        $db = \Config\Database::connect();
        $session = session();
        $id_usuario = $session->get('id_usuario');
        
        $puede_opinar = false;
        if ($session->get('isLoggedIn')) {
            $citaRealizada = $db->table('reservas')
                ->where('id_usuario', $id_usuario)
                ->where('estado', 'completada')
                ->get()->getRow();
            
            if ($citaRealizada) {
                $puede_opinar = true;
            }
        }

        $builder = $db->table('comentarios');
        $builder->select('comentarios.*, usuarios.nombre as nombre_usuario, servicios.nombre as nombre_servicio');
        $builder->join('usuarios', 'usuarios.id_usuario = comentarios.id_usuario');
        $builder->join('servicios', 'servicios.id_servicio = comentarios.id_servicio', 'left');
        $builder->orderBy('fecha', 'DESC');
        
        $data['opiniones'] = $builder->get()->getResultArray();
        $data['puede_opinar'] = $puede_opinar;

        echo view('templates/header', $data);
        echo view('opiniones_view', $data);
        echo view('templates/footer');
    }

    public function guardar() {
        $session = session();
        $db = \Config\Database::connect();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $id_usuario = $session->get('id_usuario');
        $id_servicio = $this->request->getPost('id_servicio');
        $comentario = trim($this->request->getPost('comentario') ?? '');
        $puntuacion = $this->request->getPost('puntuacion');

        $rules = [
            'id_servicio' => [
                'rules'  => 'required',
                'errors' => ['required' => 'Debes seleccionar un servicio de la lista.']
            ],
            'puntuacion'  => [
                'rules'  => 'required',
                'errors' => ['required' => 'Por favor, elige una puntuación. ⭐']
            ],
            'comentario'  => [
                'rules'  => 'required|min_length[10]|max_length[200]',
                'errors' => [
                    'required'   => 'La opinión no puede estar vacía.',
                    'min_length' => 'Tu opinión debe tener al menos 10 caracteres.',
                    'max_length' => 'Tu opinión es demasiado larga (máx. 200).'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $existe = $db->table('comentarios')
                     ->where('id_usuario', $id_usuario)
                     ->where('id_servicio', $id_servicio)
                     ->get()->getRow();

        if ($existe) {
            return redirect()->back()->withInput()->with('errors', [
                'duplicado' => 'Ya has dejado una opinión para este servicio anteriormente. ✨'
            ]);
        }

        $citaValida = $db->table('reservas')
            ->where([
                'id_usuario'  => $id_usuario,
                'id_servicio' => $id_servicio,
                'estado'      => 'completada'
            ])->get()->getRow();

        if (!$citaValida) {
            return redirect()->back()->withInput()->with('errors', [
                'seguridad' => 'Solo puedes opinar sobre servicios que ya han sido completados.'
            ]);
        }

        $data = [
            'id_usuario'  => $id_usuario,
            'id_servicio' => $id_servicio,
            'comentario'  => esc($comentario),
            'puntuacion'  => $puntuacion,
            'fecha'       => date('Y-m-d H:i:s')
        ];

        if ($db->table('comentarios')->insert($data)) {
            return redirect()->to(base_url('perfil'))->with('msg', '¡Gracias por compartir tu experiencia! ✨');
        } else {
            return redirect()->back()->withInput()->with('errors', ['db' => 'Error al guardar en la base de datos.']);
        }
    }
}