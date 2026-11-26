<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class AsistenciaModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function cantidadUsuarios()
    {
        return $this->db->where('estado !=', '0')->count_all_results('registro_numero');
    }

    public function listarEventos()
    {
        $query = $this->db->order_by('id', 'desc')->get('eventos');
        return $query ? $query->result() : false;
    }

    public function obtenerEvento($eventoId)
    {
        $query = $this->db->get_where('eventos', ['id' => $eventoId]);
        return $query ? $query->row() : false;
    }

    public function crearEvento($nombre, $fecha, $ubicacion)
    {
        $saved = $this->db->insert('eventos', [
            'nombre' => $nombre,
            'fecha' => $fecha,
            'ubicacion' => $ubicacion,
        ]);
        return $saved ? $this->db->insert_id() : false;
    }

    public function showAllRegistro($eventoId)
    {
        $query = $this->db->where('evento_id', $eventoId)->order_by('id', 'desc')->limit(20)->get('asistentes');
        return $query ? $query->result() : false;
    }

    public function updateAsistencia($eventoId, $id, $ingreso, $version)
    {
        $updated = $this->db
            ->where('id', $id)
            ->where('evento_id', $eventoId)
            ->where('version_asistencia', $version)
            ->where('ingreso !=', $ingreso)
            ->set('version_asistencia', 'version_asistencia + 1', false)
            ->update('asistentes', [
                'ingreso' => $ingreso,
                'fechayhora' => $this->fechaAsistencia($ingreso),
            ]);

        if (!$updated) {
            return false;
        }

        $query = $this->db->select('ingreso, fechayhora, version_asistencia')
            ->get_where('asistentes', ['id' => $id, 'evento_id' => $eventoId]);
        return $query ? $query->row() : false;
    }

    public function buscarasistente($eventoId, $term)
    {
        $query = $this->db
            ->where('evento_id', $eventoId)
            ->group_start()
            ->like('nombre', $term)
            ->or_like('tipo', $term)
            ->group_end()
            ->order_by('id', 'desc')
            ->get('asistentes');

        return $query ? $query->result() : false;
    }

    public function addAsistente($eventoId, $nombre, $tipo, $ingreso)
    {
        return $this->db->insert('asistentes', [
            'evento_id' => $eventoId,
            'nombre' => $nombre,
            'tipo' => $tipo,
            'ingreso' => $ingreso,
            'fechayhora' => $this->fechaAsistencia($ingreso),
        ]);
    }

    public function importarAsistentes($eventoId, array $rows)
    {
        foreach ($rows as &$row) {
            $row['evento_id'] = $eventoId;
            $row['ingreso'] = 'no';
            $row['fechayhora'] = '';
        }
        unset($row);

        if (!$this->db->trans_begin()) {
            return false;
        }

        try {
            $inserted = $this->db->insert_batch('asistentes', $rows);
            if ($inserted === count($rows) && $this->db->trans_status() && $this->db->trans_commit()) {
                return true;
            }
        } finally {
            if ($this->db->trans_active()) {
                $this->db->trans_rollback();
            }
        }
        return false;
    }

    public function showCountAllRegistro($eventoId)
    {
        $query = $this->db->select("
            COALESCE(SUM(CASE WHEN ingreso = 'si' THEN 1 ELSE 0 END), 0) AS asistieron,
            COALESCE(SUM(CASE WHEN ingreso = 'no' THEN 1 ELSE 0 END), 0) AS no_asistieron,
            COUNT(*) AS total
        ", false)->where('evento_id', $eventoId)->get('asistentes');

        return $query ? $query->row() : false;
    }

    public function descargarAsistentesCSV($eventoId)
    {
        return $this->db->select('id, nombre, tipo, ingreso, fechayhora')
            ->where('evento_id', $eventoId)->get('asistentes');
    }

    private function fechaAsistencia($ingreso)
    {
        if ($ingreso === 'no') {
            return '-';
        }

        return (new DateTimeImmutable('now', new DateTimeZone('America/Lima')))->format('d-m-Y H:i:s');
    }
}
