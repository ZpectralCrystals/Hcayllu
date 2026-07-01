<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class GenericoExport implements FromArray, ShouldAutoSize, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $datos;
    protected $estilos;

    public function __construct(array $datos, $estilos = null)
    {
        $this->datos = $datos;
        $this->estilos = $estilos;
    }

    public function array(): array
    {
        return $this->datos;
    }

    public function registerEvents(): array
    {
        if($this->estilos != null) {
            $usar_estilos = $this->estilos;

            return [
                AfterSheet::class  => function(AfterSheet $event) use ($usar_estilos)
                {
                    if(isset($usar_estilos["borde"])) {
                        $event->sheet->getStyle($usar_estilos["borde"])->applyFromArray([
                            'borders' => [
                                'allBorders' => [
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                    'color' => ['argb' => '000000'],
                                ],
                            ],
                        ]);
                    }                   

                    if(isset($usar_estilos["cabecera"])) {
                        $event->sheet->getStyle($usar_estilos["cabecera"])->getFill()->applyFromArray([
                            'fillType' => 'solid','rotation' => 0, 'color' => ['rgb' => 'D9D9D9'],
                        ]);
                    }                    

                    if(isset($usar_estilos["combinar"])) {
                        foreach ($usar_estilos["combinar"] as $combinar) {
                            $event->sheet->mergeCells($combinar);
                        }  
                    }                                     
                },
            ];

        } else {
            return [];
        } 
    }
}
