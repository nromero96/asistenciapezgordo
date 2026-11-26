<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class AsistenciaController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('AsistenciaModel');
        $this->db->db_debug = false;
    }

    public function eventos()
    {
        if (!$this->isAdmin()) {
            redirect(base_url(), 'refresh');
        }

        $eventos = $this->AsistenciaModel->listarEventos();
        if ($eventos === false) {
            show_error('No se pudo cargar la lista de eventos.', 500);
        }
        $this->load->view('pages/eventos', ['eventos' => $eventos]);
    }

    public function crearEvento()
    {
        if (!$this->authorize('POST')) {
            return;
        }

        $nombre = $this->input->post('nombre');
        $nombre = is_string($nombre) ? trim($nombre) : '';
        if ($nombre === '' || mb_strlen($nombre) > 150) {
            $this->error('Escribe un nombre de evento de hasta 150 caracteres.', 422);
            return;
        }
        $fecha = $this->input->post('fecha');
        if (!is_string($fecha) || !preg_match('/\A([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})\z/', $fecha, $partes)
            || !checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1])) {
            $this->error('Selecciona una fecha válida para el evento.', 422);
            return;
        }

        $ubicacion = $this->input->post('ubicacion');
        $ubicacion = is_string($ubicacion) ? trim($ubicacion) : '';
        if ($ubicacion === '' || mb_strlen($ubicacion) > 250) {
            $this->error('Escribe una ubicación de hasta 250 caracteres.', 422);
            return;
        }

        $id = $this->AsistenciaModel->crearEvento($nombre, $fecha, $ubicacion);
        if (!$id) {
            $this->error('No se pudo crear el evento.', 500);
            return;
        }
        $this->json(['url' => site_url('eventos/' . $id . '/asistencia')], 201);
    }

    public function index($eventoId = null)
    {
        if (!$this->isAdmin()) {
            redirect(base_url(), 'refresh');
        }
        if ($eventoId === null) {
            redirect(site_url('eventos'));
        }

        $evento = $this->eventoParaPagina($eventoId);
        $this->load->view('pages/asistencia', ['evento' => $evento]);
    }

    public function showAllRegistro($eventoId = null)
    {
        if (!$this->authorizeEvento($eventoId)) {
            return;
        }

        $rows = $this->AsistenciaModel->showAllRegistro($eventoId);
        $this->sendResult($rows, 'No se pudo cargar la lista de asistentes.');
    }

    public function updateAsistencia($eventoId = null)
    {
        if (!$this->authorizeEvento($eventoId, 'POST')) {
            return;
        }

        $id = filter_var($this->input->post('idu'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 2147483647],
        ]);
        $version = filter_var($this->input->post('version'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => 4294967295],
        ]);
        $ingreso = $this->input->post('ingreso');
        if (!$id || $version === false || !in_array($ingreso, ['si', 'no'], true)) {
            $this->error('La marcación no es válida. Recarga la página e inténtalo de nuevo.', 422);
            return;
        }

        $row = $this->AsistenciaModel->updateAsistencia($eventoId, $id, $ingreso, $version);
        if ($row === null) {
            $this->error('El asistente ya no está en la lista.', 404);
            return;
        }

        if ($row && $row->ingreso !== $ingreso) {
            $this->json([
                'error' => true,
                'message' => 'Otra persona cambió esta asistencia. Revisa el estado actualizado antes de volver a cambiarlo.',
                'asistencia' => $row,
            ], 409);
            return;
        }

        $this->sendResult($row, 'No se pudo guardar la asistencia.');
    }

    public function buscarAsistente($eventoId = null)
    {
        if (!$this->authorizeEvento($eventoId, 'POST')) {
            return;
        }

        $term = $this->input->post('searchname');
        $term = is_string($term) ? trim($term) : '';
        if ($term === '' || mb_strlen($term) > 250) {
            $this->error('Escribe un nombre o tipo de hasta 250 caracteres.', 422);
            return;
        }

        $rows = $this->AsistenciaModel->buscarasistente($eventoId, $term);
        $this->sendResult($rows, 'No se pudo realizar la búsqueda.');
    }

    public function addAsistente($eventoId = null)
    {
        if (!$this->authorizeEvento($eventoId, 'POST')) {
            return;
        }

        $nombre = $this->input->post('nombre');
        $nombre = is_string($nombre) ? trim($nombre) : '';
        $tipo = $this->input->post('tipo');
        $tipo = is_string($tipo) ? trim($tipo) : '';
        $ingreso = $this->input->post('ingreso');

        if ($nombre === '' || mb_strlen($nombre) > 250) {
            $this->error('Escribe un nombre de hasta 250 caracteres.', 422);
            return;
        }
        if ($tipo === '' || mb_strlen($tipo) > 250) {
            $this->error('Escribe un tipo de hasta 250 caracteres.', 422);
            return;
        }
        if (!in_array($ingreso, ['si', 'no'], true)) {
            $this->error('Selecciona un estado de asistencia válido.', 422);
            return;
        }

        $saved = $this->AsistenciaModel->addAsistente($eventoId, $nombre, $tipo, $ingreso);
        $this->sendResult($saved, 'No se pudo registrar al asistente.', 201);
    }

    public function importarAsistentes($eventoId = null)
    {
        if (!$this->authorizeEvento($eventoId, 'POST')) {
            return;
        }

        $file = $_FILES['archivo'] ?? [];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $this->error('Selecciona un archivo de Excel que se pueda subir.', 400);
            return;
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            $this->error('El archivo no puede superar los 5 MB.', 413);
            return;
        }

        $this->load->library('Importacion_asistentes');
        try {
            $rows = $this->importacion_asistentes->leer($file['tmp_name']);
        } catch (UnexpectedValueException $exception) {
            $this->error($exception->getMessage(), 422);
            return;
        } catch (\PhpOffice\PhpSpreadsheet\Exception $exception) {
            $this->error('No se pudo leer el archivo. Selecciona un Excel válido (.xlsx o .xls).', 422);
            return;
        }

        if (!$this->AsistenciaModel->importarAsistentes($eventoId, $rows)) {
            $this->error('No se pudo guardar la lista. Comprueba el listado antes de volver a importar.', 500);
            return;
        }

        $this->json(['importados' => count($rows)], 201);
    }

    public function getResumen($eventoId = null)
    {
        if (!$this->authorizeEvento($eventoId)) {
            return;
        }

        $this->sendResult($this->AsistenciaModel->showCountAllRegistro($eventoId), 'No se pudo cargar el resumen.');
    }

    public function descargarAsistentesCSV($eventoId = null)
    {
        if (!$this->isAdmin()) {
            show_error('Acceso restringido.', 403);
        }

        $evento = $this->eventoParaPagina($eventoId);
        $this->load->dbutil();
        $this->load->helper('download');
        $query = $this->AsistenciaModel->descargarAsistentesCSV($evento->id);
        if (!$query) {
            show_error('No se pudo generar el archivo.', 500);
        }

        $csv = $this->dbutil->csv_from_result($query, ',', "\r\n", '"');
        force_download('asistentes_evento_' . $evento->id . '_' . date('Y-m-d_H-i-s') . '.csv', $csv);
    }

    private function buscarEvento($id)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
        return $id ? $this->AsistenciaModel->obtenerEvento($id) : null;
    }

    private function eventoParaPagina($id)
    {
        $evento = $this->buscarEvento($id);
        if ($evento === false) {
            show_error('No se pudo cargar el evento.', 500);
        }
        if ($evento === null) {
            show_404();
        }
        return $evento;
    }

    private function authorizeEvento($id, $method = 'GET')
    {
        if (!$this->authorize($method)) {
            return false;
        }

        $evento = $this->buscarEvento($id);
        if (!$evento) {
            $this->error(
                $evento === false ? 'No se pudo cargar el evento.' : 'El evento no existe. Abre la lista de eventos.',
                $evento === false ? 500 : 404
            );
            return false;
        }
        return true;
    }

    private function isAdmin()
    {
        return $this->session->userdata('user') && (string) $this->session->userdata('idrol') === '1';
    }

    private function authorize($method = 'GET')
    {
        if (!$this->isAdmin()) {
            $this->error('Inicia sesión como administrador para continuar.', 403);
            return false;
        }
        if ($this->input->method(true) !== $method) {
            $this->output->set_header('Allow: ' . $method);
            $this->error('Método no permitido.', 405);
            return false;
        }
        if ($method === 'POST' && !$this->input->is_ajax_request()) {
            $this->error('La solicitud debe enviarse desde la página de asistencia.', 403);
            return false;
        }

        return true;
    }

    private function sendResult($result, $failureMessage, $status = 200)
    {
        if ($result === false) {
            $this->error($failureMessage, 500);
            return;
        }

        $this->json($result, $status);
    }

    private function error($message, $status)
    {
        $this->json(['error' => true, 'message' => $message], $status);
    }

    private function json($payload, $status)
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_header('Cache-Control: no-store')
            ->set_output(json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE));
    }
}
