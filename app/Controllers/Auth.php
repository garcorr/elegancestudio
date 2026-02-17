<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Auth extends Controller
{
    public function registro()
    {
        helper(['form']);

        $data['title'] = "Crear Cuenta | Elegance Studio";
        echo view('templates/header', $data);
        echo view('auth/registro');
        echo view('templates/footer');
    }

    public function registrar_usuario()
        {
            $db = \Config\Database::connect();
            $usuarios = $db->table('usuarios');

            $rules = [
                'nombre'           => 'required|min_length[3]',
                'email'            => 'required|valid_email|is_unique[usuarios.email]',
                'password'         => 'required|min_length[5]',
                'password_confirm' => 'required|matches[password]'
            ];

            $messages = [
                'email' => [
                    'is_unique'   => 'Este correo electrónico ya está registrado.',
                    'valid_email' => 'Por favor, introduce un correo electrónico válido.',
                    'required'    => 'El correo electrónico es obligatorio.'
                ],
                'password_confirm' => [
                    'matches' => 'Las contraseñas no coinciden.'
                ]
            ];

            if (!$this->validate($rules, $messages)) {
                $allErrors = $this->validator->getErrors();
                return redirect()->back()->withInput()->with('errors', $allErrors);
            }

            $data = [
                'nombre'     => $this->request->getPost('nombre'),
                'email'      => $this->request->getPost('email'),
                'contraseña' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'rol'        => 'cliente'
            ];

            $usuarios->insert($data);
            return redirect()->to(base_url('login'))->with('msg', '¡Cuenta creada con éxito!');
        }

    public function login()
    {
        $data['title'] = "Iniciar Sesión | Elegance Studio";
        echo view('templates/header', $data);
        echo view('auth/login');
        echo view('templates/footer');
    }

    public function iniciar_sesion()
    {
        $session = session();
        $db = \Config\Database::connect();
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $usuario = $db->table('usuarios')->where('email', $email)->get()->getRowArray();

        if ($usuario) {
            if (password_verify($password, $usuario['contraseña'])) {
                
                $ses_data = [
                    'id_usuario' => $usuario['id_usuario'],
                    'nombre'     => $usuario['nombre'],
                    'email'      => $usuario['email'],
                    'rol'        => $usuario['rol'],
                    'isLoggedIn' => TRUE 
                ];
                $session->set($ses_data);

                if ($usuario['rol'] == 'admin') {
                    return redirect()->to(base_url('admin/dashboard'));
                } else {
                    return redirect()->to(base_url('perfil'));
                }

            } else {
                return redirect()->to(base_url('login'))->withInput()->with('error', 'La contraseña es incorrecta.');
            }
        } else {
            return redirect()->to(base_url('login'))->withInput()->with('error', 'Este email no está registrado.');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(base_url('login'))->with('success_msg', 'Sesión cerrada correctamente.');
    }
}