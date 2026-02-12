<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservaModel extends Model
{
    protected $table            = 'reservas';
    protected $primaryKey       = 'id_reserva';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_usuario', 'id_servicio', 'fecha', 'hora', 'estado'];

    public function getReservasPorUsuario($id_usuario)
    {
        return $this->select('reservas.*, servicios.nombre as servicio_nombre, servicios.precio as servicio_precio')
                    ->join('servicios', 'servicios.id_servicio = reservas.id_servicio')
                    ->where('reservas.id_usuario', $id_usuario)
                    ->orderBy('reservas.fecha', 'ASC')
                    ->findAll();
    }
}