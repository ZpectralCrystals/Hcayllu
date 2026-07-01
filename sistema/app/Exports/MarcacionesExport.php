<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MarcacionesExport implements FromQuery, WithHeadings, WithMapping
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            "TIPO",
            "CATEGORÍA",
            "DOCUMENTO",
            "NUMERO",
            "NOMBRE",
            "APELLIDO PATERNO",
            "APELLIDO MATERNO",
            "AREA",
            "CARGO",
            "SERVICIO",
            "SEDE",
            "FECHA",
            "ESTADO",
            "REGISTRADOR"
        ];
    }

    public function map($row): array
    {
        return [
            $row->tipo,
            $row->categoria,
            $row->documento,
            $row->numero,
            $row->nombre,
            $row->apellido_paterno,
            $row->apellido_materno,
            $row->area,
            $row->cargo,
            $row->servicio,
            $row->sede,
            $row->fecha,
            $row->estado,
            $row->registrador,
        ];
    }
}
