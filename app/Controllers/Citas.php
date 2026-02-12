<?php

namespace App\Controllers;

use App\Models\ReservaModel;
use App\Models\ServicioModel;

class Citas extends BaseController
{
    public function index() {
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

        // 1. Recogemos los datos del formulario
        $id_servicio = $this->request->getPost('id_servicio');
        $fecha       = $this->request->getPost('fecha');
        $hora        = $this->request->getPost('hora');

        // --- AQUÍ ESTABA EL FALLO: Hay que definir las fechas para poder comparar ---
        $hoy = date('Y-m-d'); 
        $max_fecha = date('Y-m-d', strtotime('+3 months')); 
        // ----------------------------------------------------------------------------

        // 2. Validaciones
        if (empty($id_servicio)) {
            return redirect()->back()->withInput()->with('error', 'Por favor, selecciona un tratamiento.');
        }
        
        if (empty($fecha)) {
            return redirect()->back()->withInput()->with('error', 'Debes elegir un día para tu cita.');
        }

        // Ahora ya no dará error porque $hoy y $max_fecha existen
        if ($fecha < $hoy || $fecha > $max_fecha) {
            return redirect()->back()->withInput()->with('error', 'La fecha seleccionada no es válida (máximo 3 meses vista).');
        }

        if (empty($hora)) {
            return redirect()->back()->withInput()->with('error', 'No olvides seleccionar la hora.');
        }

        $existe = $db->table('reservas')
                     ->where(['fecha' => $fecha, 'hora' => $hora, 'estado !=' => 'cancelada'])
                     ->countAllResults();

        if ($existe > 0) {
            return redirect()->back()->withInput()->with('error', 'Esa hora ya se ha ocupado, elige otra.');
        }

        // 3. Si todo está bien, guardamos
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
            return redirect()->back()->withInput()->with('error', 'Vaya, algo falló al guardar. Inténtalo de nuevo.');
        }
    }

    public function cancelar($id)
    {
        $reservaModel = new ReservaModel();
        
        // Verificamos que la cita pertenezca al usuario logueado (Seguridad TFG)
        $cita = $reservaModel->where('id_reserva', $id)
                            ->where('id_usuario', session()->get('id_usuario'))
                            ->first();

        if (!$cita) {
            return redirect()->back()->with('error', 'No tienes permiso para cancelar esta cita.');
        }

        // Cambiamos el estado a cancelada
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

        // 1. Sacamos las horas que ya existen para ese día y que NO estén canceladas
        $ocupadas = $db->table('reservas')
                    ->select('hora')
                    ->where('fecha', $fechaSeleccionada)
                    ->where('estado !=', 'cancelada')
                    ->get()
                    ->getResultArray();

        // Convertimos a un array simple: ['10:00:00', '12:30:00']
        $horasOcupadas = array_column($ocupadas, 'hora');

        // 2. Definimos el horario de Nuria (Elegance Studio)
        $horarioPosible = ['09:00', '10:00', '11:00', '12:00', '16:00', '17:00', '18:00', '19:00'];

        // 3. Filtramos: solo devolvemos las que NO están en el array de ocupadas
        $disponibles = [];
        foreach ($horarioPosible as $h) {
            // Formateamos para comparar (09:00 vs 09:00:00)
            $h_completa = $h . ":00"; 
            if (!in_array($h_completa, $horasOcupadas)) {
                $disponibles[] = $h;
            }
        }

        return $this->response->setJSON($disponibles);
    }
}