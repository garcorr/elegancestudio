<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Admin extends Controller
{
    private function checkAuth() {
        if (!session()->get('isLoggedIn') || session()->get('rol') != 'admin') {
            return false;
        }
        return true;
    }

    public function dashboard()
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'))->with('error_msg', 'Acceso denegado.');

        $db = \Config\Database::connect();

        $data['total_usuarios'] = $db->table('usuarios')
                                    ->where('rol', 'cliente') 
                                    ->countAllResults();

        $data['total_reservas'] = $db->table('reservas')->countAll();

        $query = $db->table('reservas')
                    ->selectSum('servicios.precio', 'total_dinero')
                    ->join('servicios', 'servicios.id_servicio = reservas.id_servicio')
                    ->where('reservas.estado !=', 'cancelada')
                    ->get();
        
        $resultado = $query->getRow();
        $data['suma_total'] = $resultado->total_dinero ?? 0;

        $data['proximas_reservas'] = $db->table('reservas')
            ->select('reservas.*, usuarios.nombre as cliente, servicios.nombre as servicio')
            ->join('usuarios', 'usuarios.id_usuario = reservas.id_usuario')
            ->join('servicios', 'servicios.id_servicio = reservas.id_servicio')
            ->orderBy('fecha', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        return view('admin/dashboard', $data);
    }

    public function servicios() {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $data['servicios'] = $db->table('servicios')
            ->select('servicios.*, categorias.nombre as cat_nombre')
            ->join('categorias', 'categorias.id_categoria = servicios.id_categoria')
            ->get()->getResultArray();
        
        $data['categorias'] = $db->table('categorias')->get()->getResultArray();
        
        return view('admin/servicios', $data);
    }

    public function guardarServicio() {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $nombre = $this->request->getPost('nombre');
        $precio = $this->request->getPost('precio');
        $descripcion = $this->request->getPost('descripcion');
        $id_cat = $this->request->getPost('id_categoria');

        if (empty($nombre)) return redirect()->back()->with('error_msg', '¡Oye! Se te ha olvidado poner el nombre del servicio.');
        if (empty($descripcion)) return redirect()->back()->with('error_msg', 'La descripción es necesaria para informar a las clientas.');
        if (empty($id_cat)) return redirect()->back()->with('error_msg', 'Debes elegir una categoría para organizar el servicio.');
        if ($precio === "" || $precio === null) return redirect()->back()->with('error_msg', 'El precio es obligatorio.');
        if (strpos($precio, '.') !== false || strpos($precio, ',') !== false) return redirect()->back()->with('error_msg', 'Pon un precio sin decimales.');
        if ((int)$precio <= 0) {
            return redirect()->back()->with('error_msg', 'El precio debe ser mayor que 0. ¡No vamos a trabajar gratis! 😉');
        }

        $db = \Config\Database::connect();
        $data = [
            'nombre'       => $nombre,
            'descripcion'  => $descripcion,
            'precio'       => (int)$precio,
            'id_categoria' => $id_cat,
        ];

        $db->table('servicios')->insert($data);
        return redirect()->to(base_url('admin/servicios'))->with('success_msg', 'Servicio creado correctamente');
    }

    public function borrarServicio($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();

        $hayReservas = $db->table('reservas')->where('id_servicio', $id)->countAllResults();
        if ($hayReservas > 0) {
            return redirect()->back()->with('error_msg', "No puedes borrarlo: hay $hayReservas citas registradas con este servicio. Cancélalas o bórralas primero.");
        }

        $db->table('servicios')->where('id_servicio', $id)->delete();
        return redirect()->to(base_url('admin/servicios'))->with('success_msg', 'Servicio eliminado correctamente');
    }

    public function editarServicio($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $data['servicio'] = $db->table('servicios')->where('id_servicio', $id)->get()->getRowArray();
        $data['categorias'] = $db->table('categorias')->get()->getResultArray();

        if (!$data['servicio']) return redirect()->to(base_url('admin/servicios'))->with('error_msg', 'Servicio no encontrado');

        return view('admin/editar_servicio', $data);
    }

    public function actualizarServicio($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $nombre = $this->request->getPost('nombre');
        $precio = $this->request->getPost('precio');
        $descripcion = $this->request->getPost('descripcion');
        $id_cat = $this->request->getPost('id_categoria');

        if (empty($nombre) || empty($descripcion) || empty($id_cat) || $precio === "") return redirect()->back()->with('error_msg', 'No puedes dejar campos vacíos.');
        if (strpos($precio, '.') !== false || strpos($precio, ',') !== false) return redirect()->back()->with('error_msg', 'El precio debe ser un número entero.');
        if ((int)$precio <= 0) {
            return redirect()->back()->with('error_msg', 'El precio debe ser mayor que 0. ¡No vamos a trabajar gratis! 😉');
        }

        $db = \Config\Database::connect();
        $db->table('servicios')->where('id_servicio', $id)->update([
            'nombre'       => $nombre,
            'descripcion'  => $descripcion,
            'precio'       => (int)$precio,
            'id_categoria' => $id_cat,
        ]);

        return redirect()->to(base_url('admin/servicios'))->with('success_msg', 'Servicio actualizado correctamente');
    }

    public function categorias() {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $data['categorias'] = $db->table('categorias')->get()->getResultArray();
        return view('admin/categorias', $data);
    }

    public function guardarCategoria() {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $nombre = $this->request->getPost('nombre');
        $img = $this->request->getFile('imagen_cat');

        if (empty($nombre)) return redirect()->back()->with('error_msg', 'Escribe el nombre de la categoría.');

        $nombreImagen = null;
        if ($img->isValid() && !$img->hasMoved()) {
            $nombreImagen = $img->getRandomName();
            $img->move('assets/img/', $nombreImagen);
        } else {
            return redirect()->back()->with('error_msg', 'Debes subir una imagen para la categoría.');
        }

        $db = \Config\Database::connect();
        $db->table('categorias')->insert(['nombre' => $nombre, 'imagen_cat' => $nombreImagen]);
        return redirect()->to(base_url('admin/categorias'))->with('success_msg', 'Categoría creada con éxito');
    }

    public function borrarCategoria($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $conServicios = $db->table('servicios')->where('id_categoria', $id)->countAllResults();
        if ($conServicios > 0) return redirect()->back()->with('error_msg', 'No puedes borrarla: hay servicios que la están usando.');

        $db->table('categorias')->where('id_categoria', $id)->delete();
        return redirect()->to(base_url('admin/categorias'))->with('success_msg', 'Categoría eliminada');
    }

    public function editarCategoria($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $data['categoria'] = $db->table('categorias')->where('id_categoria', $id)->get()->getRowArray();
        if (!$data['categoria']) return redirect()->to(base_url('admin/categorias'))->with('error_msg', 'Categoría no encontrada');
        return view('admin/editar_categoria', $data);
    }

    public function actualizarCategoria($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $nombre = $this->request->getPost('nombre');
        $img = $this->request->getFile('imagen_cat');
        if (empty($nombre)) return redirect()->back()->with('error_msg', 'El nombre no puede estar vacío.');

        $db = \Config\Database::connect();
        $updateData = ['nombre' => $nombre];
        if ($img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            $img->move('assets/img/', $newName);
            $updateData['imagen_cat'] = $newName;
        }
        $db->table('categorias')->where('id_categoria', $id)->update($updateData);
        return redirect()->to(base_url('admin/categorias'))->with('success_msg', 'Categoría actualizada con éxito');
    }

    public function colores() {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $data['colores'] = $db->table('colores')->get()->getResultArray();
        return view('admin/colores', $data);
    }

    public function guardarColor() {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $nombre = $this->request->getPost('nombre');
        $hex = $this->request->getPost('codigo_hex');
        if (empty($nombre)) return redirect()->back()->with('error_msg', '¡Ups! Tienes que ponerle un nombre al color.');
        if (empty($hex)) return redirect()->back()->with('error_msg', 'Debes seleccionar una tonalidad.');

        $db = \Config\Database::connect();
        $db->table('colores')->insert(['nombre' => $nombre, 'codigo_hex' => $hex]);
        return redirect()->to(base_url('admin/colores'))->with('success_msg', 'Color añadido correctamente.');
    }

    public function editarColor($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $data['color'] = $db->table('colores')->where('id_color', $id)->get()->getRowArray();
        return view('admin/editar_color', $data);
    }

    public function actualizarColor($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $nombre = $this->request->getPost('nombre');
        $hex = $this->request->getPost('codigo_hex');
        if (empty($nombre)) return redirect()->back()->with('error_msg', 'El nombre no puede quedar vacío.');

        $db = \Config\Database::connect();
        $db->table('colores')->where('id_color', $id)->update(['nombre' => $nombre, 'codigo_hex' => $hex]);
        return redirect()->to(base_url('admin/colores'))->with('success_msg', 'Color actualizado con éxito.');
    }

    public function borrarColor($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $db->table('colores')->where('id_color', $id)->delete();
        return redirect()->to(base_url('admin/colores'))->with('success_msg', 'Color eliminado');
    }

    public function usuarios() {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $data['usuarios'] = $db->table('usuarios')->get()->getResultArray();
        return view('admin/usuarios', $data);
    }

    public function guardarUsuario() {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $nombre = $this->request->getPost('nombre');
        $email  = $this->request->getPost('email');
        $pass   = $this->request->getPost('contraseña');
        $rol    = $this->request->getPost('rol');

        if (empty($nombre) || empty($email) || empty($pass)) return redirect()->back()->with('error_msg', 'Todos los campos son obligatorios.');

        $db = \Config\Database::connect();
        $existe = $db->table('usuarios')->where('email', $email)->countAllResults();
        if ($existe > 0) return redirect()->back()->with('error_msg', 'Este correo ya está registrado.');

        $db->table('usuarios')->insert([
            'nombre'     => $nombre,
            'email'      => $email,
            'contraseña' => password_hash($pass, PASSWORD_DEFAULT),
            'rol'        => $rol
        ]);

        return redirect()->to(base_url('admin/usuarios'))->with('success_msg', 'Usuario registrado correctamente.');
    }

    public function borrarUsuario($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        
        if ($id == 1) return redirect()->back()->with('error_msg', 'No puedes eliminar al admin principal.');

        $citasActivas = $db->table('reservas')->where('id_usuario', $id)->where('estado !=', 'cancelada')->countAllResults();
        if ($citasActivas > 0) {
            return redirect()->back()->with('error_msg', 'No puedes borrar a este cliente porque tiene citas activas.');
        }

        $db->table('usuarios')->where('id_usuario', $id)->delete();
        return redirect()->to(base_url('admin/usuarios'))->with('success_msg', 'Usuario eliminado.');
    }

    public function editarUsuario($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $data['usuario'] = $db->table('usuarios')->where('id_usuario', $id)->get()->getRowArray();
        if (!$data['usuario']) return redirect()->to(base_url('admin/usuarios'))->with('error_msg', 'Usuario no encontrado');
        return view('admin/editar_usuario', $data);
    }

    public function actualizarUsuario($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $nombre = $this->request->getPost('nombre');
        $email  = $this->request->getPost('email');
        $rol    = $this->request->getPost('rol');
        $pass   = $this->request->getPost('password');

        if (empty($nombre) || empty($email)) return redirect()->back()->with('error_msg', 'Nombre y email obligatorios.');

        $db = \Config\Database::connect();
        $updateData = ['nombre' => $nombre, 'email' => $email, 'rol' => $rol];
        if (!empty($pass)) $updateData['contraseña'] = password_hash($pass, PASSWORD_DEFAULT);

        $db->table('usuarios')->where('id_usuario', $id)->update($updateData);
        return redirect()->to(base_url('admin/usuarios'))->with('success_msg', 'Datos actualizados');
    }

    public function reservas() {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $data['reservas'] = $db->table('reservas')
            ->select('reservas.*, usuarios.nombre as cliente, servicios.nombre as servicio, servicios.precio')
            ->join('usuarios', 'usuarios.id_usuario = reservas.id_usuario')
            ->join('servicios', 'servicios.id_servicio = reservas.id_servicio')
            ->orderBy('fecha', 'DESC')
            ->orderBy('hora', 'DESC')
            ->get()->getResultArray();
        
        return view('admin/reservas', $data);
    }

   public function cambiarEstado($id, $nuevo_estado) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        
        $db = \Config\Database::connect();
        
        // Usamos trim y strtolower para asegurar que coincida con el CSS
        $estado_limpio = strtolower(trim($nuevo_estado));
        
        $db->table('reservas')
        ->where('id_reserva', $id)
        ->update(['estado' => $estado_limpio]);
        
        return redirect()->to(base_url('admin/reservas'))->with('msg', 'Estado actualizado a ' . $estado_limpio);
    }

    public function borrarReserva($id) {
        if (!$this->checkAuth()) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $db->table('reservas')->where('id_reserva', $id)->delete();
        return redirect()->to(base_url('admin/reservas'))->with('success_msg', 'Cita eliminada.');
    }

    public function logout() {
        session()->destroy();
        return redirect()->to(base_url('login'))->with('success_msg', 'Sesión cerrada.');
    }

    public function comentarios() {
    $db = \Config\Database::connect();
    $builder = $db->table('comentarios');
    $builder->select('comentarios.*, usuarios.nombre as cliente, servicios.nombre as servicio');
    $builder->join('usuarios', 'usuarios.id_usuario = comentarios.id_usuario');
    $builder->join('servicios', 'servicios.id_servicio = comentarios.id_servicio');
    $builder->orderBy('fecha', 'DESC');
    
    $data['comentarios'] = $builder->get()->getResultArray();

    return view('admin/comentarios', $data);
}

    public function borrar_comentario($id)
    {
        $db = \Config\Database::connect();
        $db->table('comentarios')->where('id_comentario', $id)->delete();
        
        return redirect()->to(base_url('admin/comentarios'))->with('msg', 'Opinión eliminada con éxito.');
    }


    public function actualizar_comentario($id) {
        $db = \Config\Database::connect();
        $data = [
            'comentario' => $this->request->getPost('comentario'),
            'puntuacion' => $this->request->getPost('puntuacion')
        ];
        
        $db->table('comentarios')->where('id_comentario', $id)->update($data);
        return redirect()->to(base_url('admin/comentarios'))->with('msg', 'Opinión actualizada correctamente.');
    }

public function editar_cita($id)
{
    $session = session();
    $db = \Config\Database::connect();
    
    $builder = $db->table('reservas');
    $builder->select('reservas.*, usuarios.nombre as cliente, servicios.nombre as servicio');
    $builder->join('usuarios', 'usuarios.id_usuario = reservas.id_usuario');
    $builder->join('servicios', 'servicios.id_servicio = reservas.id_servicio');
    $builder->where('id_reserva', $id);
    
    $data['cita'] = $builder->get()->getRowArray();

    if (!$data['cita']) {
        return redirect()->to(base_url('admin/reservas'))->with('error', 'Cita no encontrada');
    }

    echo view('admin/editar_cita', $data);
}

    public function actualizar_cita()
    {
        $db = \Config\Database::connect();
        
        $id_reserva = $this->request->getPost('id_reserva');
        $fecha = $this->request->getPost('fecha');
        $hora = $this->request->getPost('hora');
        $estado = $this->request->getPost('estado');
        $notas = $this->request->getPost('notas_admin');

        if ($fecha < date('Y-m-d')) {
            return redirect()->back()->with('error_msg', 'No puedes programar una cita en el pasado.');
        }

        $existe = $db->table('reservas')
                    ->where('fecha', $fecha)
                    ->where('hora', $hora)
                    ->where('id_reserva !=', $id_reserva) 
                    ->where('estado !=', 'cancelada') 
                    ->get()
                    ->getRow();

        if ($existe) {
            return redirect()->back()->with('error_msg', '¡Error! Ya hay una cita reservada para el día ' . date('d/m/Y', strtotime($fecha)) . ' a las ' . $hora);
        }

        $data = [
            'fecha'       => $fecha,
            'hora'        => $hora,
            'estado'      => $estado,
            'notas_admin' => $notas
        ];

        $db->table('reservas')->where('id_reserva', $id_reserva)->update($data);

        return redirect()->to(base_url('admin/reservas'))->with('msg', 'Cita actualizada y horario verificado.');
    }
}