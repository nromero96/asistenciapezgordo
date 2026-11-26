<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class ExcelImportModel extends CI_Model
{
    public function replaceRows(array $rows)
    {
        $debug = $this->db->db_debug;
        $this->db->db_debug = false;

        try {
            if (!$this->db->trans_start()) {
                return false;
            }

            if ($this->db->empty_table('registro_demo')) {
                $this->db->insert_batch('registro_demo', $rows);
            }

            return $this->db->trans_complete();
        } finally {
            $this->db->db_debug = $debug;
        }
    }
}
