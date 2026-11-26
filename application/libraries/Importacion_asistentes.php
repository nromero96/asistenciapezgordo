<?php

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

defined('BASEPATH') OR exit('No direct script access allowed');

class Importacion_asistentes
{
    private const MAX_FILAS = 5001;

    public function leer(string $ruta): array
    {
        $reader = IOFactory::createReaderForFile($ruta, [IOFactory::READER_XLSX, IOFactory::READER_XLS]);
        $info = $reader->listWorksheetInfo($ruta)[0] ?? null;
        if ($info === null) {
            throw new UnexpectedValueException('El archivo no contiene hojas.');
        }
        if ($info['totalRows'] > self::MAX_FILAS) {
            throw new UnexpectedValueException('La primera hoja puede contener hasta 5.000 filas de asistentes.');
        }

        $reader->setLoadSheetsOnly($info['worksheetName']);
        $reader->setReadDataOnly(true);
        $reader->setReadFilter(new class implements IReadFilter {
            public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
            {
                return in_array($columnAddress, ['A', 'B'], true);
            }
        });
        $workbook = $reader->load($ruta);
        try {
            return $this->leerHoja($workbook->getSheet(0));
        } finally {
            $workbook->disconnectWorksheets();
        }
    }

    private function leerHoja(Worksheet $hoja): array
    {
        $encabezados = array_map(
            fn ($columna) => mb_strtolower($this->texto($hoja, $columna . '1')),
            ['A', 'B']
        );
        if ($encabezados !== ['nombre', 'tipo']) {
            throw new UnexpectedValueException('Usa Nombre y Tipo como encabezados de las columnas A y B.');
        }

        $rows = [];
        $ultimaFila = $hoja->getHighestDataRow();
        for ($fila = 2; $fila <= $ultimaFila; $fila++) {
            $nombre = $this->texto($hoja, 'A' . $fila);
            $tipo = $this->texto($hoja, 'B' . $fila);
            if ($nombre === '' && $tipo === '') {
                continue;
            }
            if ($nombre === '' || $tipo === '' || mb_strlen($nombre) > 250 || mb_strlen($tipo) > 250) {
                throw new UnexpectedValueException("Fila $fila: escribe un nombre y un tipo válidos de hasta 250 caracteres.");
            }
            $rows[] = [
                'nombre' => $nombre,
                'tipo' => $tipo,
            ];
        }
        if (!$rows) {
            throw new UnexpectedValueException('El archivo no contiene asistentes debajo de los encabezados.');
        }
        return $rows;
    }

    private function texto(Worksheet $hoja, string $celda): string
    {
        $value = $hoja->getCell($celda)->getValue();
        if ($value === null) {
            return '';
        }
        if ($value instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
            $value = $value->getPlainText();
        }
        if (!is_string($value) || str_starts_with($value, '=')) {
            throw new UnexpectedValueException("Celda $celda: escribe texto sin fórmulas.");
        }
        return trim($value);
    }
}
