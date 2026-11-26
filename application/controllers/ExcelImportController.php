<?php

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Exception as SpreadsheetReaderException;

defined('BASEPATH') OR exit('No direct script access allowed');

class ExcelImportController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ExcelImportModel');
    }

    public function index()
    {
    }

    public function import()
    {
        if (!$this->session->userdata('user') || $this->session->userdata('idrol') != '1') {
            show_error('Acceso restringido.', 403);
        }

        $this->output->set_content_type('application/json');
        $file = $_FILES['file'] ?? null;
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $this->output->set_status_header(400)->set_output('false');
            return;
        }

        try {
            $workbook = IOFactory::load($file['tmp_name']);
        } catch (SpreadsheetReaderException $exception) {
            $this->output->set_status_header(400)->set_output('false');
            return;
        }

        $rows = [];
        foreach ($workbook->getWorksheetIterator() as $worksheet) {
            $lastRow = $worksheet->getHighestDataRow();
            for ($row = 2; $row <= $lastRow; $row++) {
                $number = $worksheet->getCell('A' . $row)->getValue();
                $status = $worksheet->getCell('B' . $row)->getValue();
                if (($number === null || $number === '') && ($status === null || $status === '')) {
                    continue;
                }

                $rows[] = ['numero' => $number, 'estado' => $status];
            }
        }
        $workbook->disconnectWorksheets();

        if (!$rows) {
            $this->output->set_status_header(400)->set_output('false');
            return;
        }

        $this->output->set_output(json_encode($this->ExcelImportModel->replaceRows($rows)));
    }
}
