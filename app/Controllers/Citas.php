<?php

namespace App\Controllers;

use App\Models\ReservaModel;
use App\Models\ServicioModel;

class Citas extends BaseController
{
    public function index() {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'))->with('error', 'Debes iniciar sesión para pedir una cita.');
        }

        $db = \Config\Database::connect();
        $data = [
            'categorias' => $db->table('categorias')->get()->getResultArray(),
            'servicios'  => $db->table('servicios')->get()->getResultArray(),
            'title'      => 'Reservar Cita'
        ];
        return view('templates/header', $data) . view('auth/nueva_cita', $data) . view('templates/footer');
    }

    
    public function guardar()
    {
        $db = \Config\Database::connect();
        $reservaModel = new ReservaModel();

        $id_servicio = $this->request->getPost('id_servicio');
        $fecha       = $this->request->getPost('fecha');
        $hora        = $this->request->getPost('hora');

        $hoy = date('Y-m-d'); 
        $max_fecha = date('Y-m-d', strtotime('+3 months')); 

        if (empty($id_servicio)) {
            return redirect()->back()->withInput()->with('error', 'Por favor, selecciona un tratamiento.');
        }
        
        if (empty($fecha)) {
            return redirect()->back()->withInput()->with('error', 'Debes elegir un día para tu cita.');
        }

        if ($fecha < $hoy || $fecha > $max_fecha) {
            return redirect()->back()->withInput()->with('error', 'La fecha seleccionada no es válida.');
        }

        if (empty($hora)) {
            return redirect()->back()->withInput()->with('error', 'No olvides seleccionar la hora.');
        }

        $hora_actual = date('H:i:s');
        if ($fecha == $hoy && $hora < $hora_actual) {
            return redirect()->back()->withInput()->with('error', 'Vaya, esa hora ya ha pasado para el día de hoy.');
        }
        // --------------------------------------------------

        $existe = $db->table('reservas')
                    ->where(['fecha' => $fecha, 'hora' => $hora, 'estado !=' => 'cancelada'])
                    ->countAllResults();

        if ($existe > 0) {
            return redirect()->back()->withInput()->with('error', 'Esa hora ya se ha ocupado, elige otra.');
        }

        $data = [
            'id_usuario'  => session()->get('id_usuario'),
            'id_servicio' => $id_servicio,
            'fecha'       => $fecha,
            'hora'        => $hora,
            'estado'      => 'pendiente'
        ];

        if ($reservaModel->insert($data)) {
            return redirect()->to(base_url('perfil'))->with('msg', '¡Cita solicitada! Nuria la revisará pronto.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Vaya, algo falló al guardar.');
        }
    }

    public function cancelar($id)
    {
        $reservaModel = new ReservaModel();
        
        $cita = $reservaModel->where('id_reserva', $id)
                            ->where('id_usuario', session()->get('id_usuario'))
                            ->first();

        if (!$cita) {
            return redirect()->back()->with('error', 'No tienes permiso para cancelar esta cita.');
        }

        if ($reservaModel->update($id, ['estado' => 'cancelada'])) {
            return redirect()->to(base_url('perfil'))->with('msg', 'La cita ha sido cancelada correctamente.');
        } else {
            return redirect()->back()->with('error', 'No se pudo cancelar la cita.');
        }
    }

        public function obtenerHorasDisponibles()
            {
                $fechaSeleccionada = $this->request->getPost('fecha');
                $db = \Config\Database::connect();
                
                $ocupadas = $db->table('reservas')
                            ->select('hora')
                            ->where('fecha', $fechaSeleccionada)
                            ->where('estado !=', 'cancelada')
                            ->get()
                            ->getResultArray();

                $horasOcupadas = array_column($ocupadas, 'hora');

                $horarioPosible = ['09:00', '10:00', '11:00', '12:00', '16:00', '17:00', '18:00', '19:00'];

                $hoy = date('Y-m-d');
                $horaActual = date('H:i');

                $disponibles = [];
                foreach ($horarioPosible as $h) {
                    $h_completa = $h . ":00"; 
                    
                    if (!in_array($h_completa, $horasOcupadas)) {
                        
                        if ($fechaSeleccionada == $hoy) {
                            if ($h > $horaActual) {
                                $disponibles[] = $h;
                            }
                        } else {
                            $disponibles[] = $h;
                        }
                    }
                }

                return $this->response->setJSON($disponibles);
            }
}