<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertCqxSetMaterialesFromExcel extends Migration
{


    protected $datos = [
        ['Nombre' => 'SET DE CESAREA Nº 1', 'TotalPiezas' => 33],
        ['Nombre' => 'SET DE CESAREA Nº 2', 'TotalPiezas' => 36],
        ['Nombre' => 'SET DE CESAREA Nº 3', 'TotalPiezas' => 34],
        ['Nombre' => 'SET DE CESAREA Nº 4', 'TotalPiezas' => 34],
        ['Nombre' => 'SET DE CESAREA Nº 5', 'TotalPiezas' => 34],
        ['Nombre' => 'SET DE CESAREA Nº 6', 'TotalPiezas' => 34],
        ['Nombre' => 'SET DE CESAREA Nº 7', 'TotalPiezas' => 35],
        ['Nombre' => 'SET DE CESAREA Nº 8', 'TotalPiezas' => 34],
        ['Nombre' => 'SET DE LEGRADO UTERINO Nº 1 PUERPERAL', 'TotalPiezas' => 14],
        ['Nombre' => 'SET DE LEGRADO UTERINO Nº 3 PUERPERAL', 'TotalPiezas' => 12],
        ['Nombre' => 'SET DE LEGRADO UTERINO Nº 7 PUERPERAL', 'TotalPiezas' => 12],
        ['Nombre' => 'SET DE LEGRADO UTERINO Nº 6', 'TotalPiezas' => 19],
        ['Nombre' => 'SET DE AMEU Nº 1', 'TotalPiezas' => 4],
        ['Nombre' => 'SET DE AMEU Nº 2', 'TotalPiezas' => 5],
        ['Nombre' => 'SET DE AMEU Nº 3', 'TotalPiezas' => 5],
        ['Nombre' => 'SET DE AMEU Nº 4', 'TotalPiezas' => 5],
        ['Nombre' => 'SET DE LEGRADO UTERINO Nº 2', 'TotalPiezas' => 19],
        ['Nombre' => 'SET DE LEGRADO UTERINO Nº 4', 'TotalPiezas' => 19],
        ['Nombre' => 'SET DE LEGRADO UTERINO Nº 5', 'TotalPiezas' => 19],
        ['Nombre' => 'SET DE CONO FRIO Nº 1', 'TotalPiezas' => 36],
        ['Nombre' => 'SET DE CONO FRIO Nº2', 'TotalPiezas' => 32],
        ['Nombre' => 'SET DE CONO FRIO Nº 3', 'TotalPiezas' => 44],
        ['Nombre' => 'SET DE ANTICONCEPCION QUIRURGICA VOLUNTARIA (AQV) Nº 1', 'TotalPiezas' => 30],
        ['Nombre' => 'SET DE ANTICONCEPCION QUIRURGICA VOLUNTARIA (AQV) Nº 2', 'TotalPiezas' => 24],
        ['Nombre' => 'SET DE HISTERECTOMIA VAGINAL', 'TotalPiezas' => 61],
        ['Nombre' => 'SET DE HISTERECTOMIA ABDOMINAL Nº 1', 'TotalPiezas' => 56],
        ['Nombre' => 'SET DE HISTERECTOMIA ABDOMINAL Nº 2', 'TotalPiezas' => 56],
        ['Nombre' => 'SET DE APENDICE N° 1', 'TotalPiezas' => 36],
        ['Nombre' => 'APENDICE Nº 2', 'TotalPiezas' => 37],
        ['Nombre' => 'APENDICE Nº 3', 'TotalPiezas' => 37],
        ['Nombre' => 'SET DE APENDICE PEDIATRICO', 'TotalPiezas' => 35],
        ['Nombre' => 'SET DE HERNIA PEDIATRICO Nº 1', 'TotalPiezas' => 28],
        ['Nombre' => 'SET DE HERNIA PEDIATRICA Nº 2', 'TotalPiezas' => 28],
        ['Nombre' => 'SET DE HERNIA ADULTO Nº 1', 'TotalPiezas' => 36],
        ['Nombre' => 'SET DE HERNIA ADULTO Nº 2', 'TotalPiezas' => 40],
        ['Nombre' => 'SET DE HERNIA ADULTO Nº 3', 'TotalPiezas' => 40],
        ['Nombre' => 'SET DE VESICULA Nº 1', 'TotalPiezas' => 42],
        ['Nombre' => 'SET DE VESICULA Nº 2', 'TotalPiezas' => 53],
        ['Nombre' => 'SET DE LAPARATOMIA', 'TotalPiezas' => 57],
        ['Nombre' => 'SET DE ABDOMEN', 'TotalPiezas' => 74],
        ['Nombre' => 'SET DE UROLOGIA Nº 1', 'TotalPiezas' => 48],
        ['Nombre' => 'SET DE UROLOGIA Nº 2', 'TotalPiezas' => 48],
        ['Nombre' => 'SET DE RTU- PROSTATA', 'TotalPiezas' => 8],
        ['Nombre' => 'SET DE TRAUMATOLOGIA Nº 1 AMPUTACIONES', 'TotalPiezas' => 36],
        ['Nombre' => 'SET TRAUMATOLOGIA Nº 3-FRACTURA', 'TotalPiezas' => 28],
        ['Nombre' => 'SET TRAUMATOLOGIA  Nº 2', 'TotalPiezas' => 25],
        ['Nombre' => 'SET DE TENORRAFIA', 'TotalPiezas' => 22],
        ['Nombre' => 'CAJA Nº 1   COLELAP', 'TotalPiezas' => 25],
        ['Nombre' => 'CAJA Nº 2 COLELAP', 'TotalPiezas' => 25],
        ['Nombre' => 'CAJA Nº 3 COLELAP', 'TotalPiezas' => 25],
        ['Nombre' => 'CAJA Nº 4 COLELAP', 'TotalPiezas' => 25],
        ['Nombre' => 'CAJA Nº 5 COLELAP', 'TotalPiezas' => 13],
        ['Nombre' => 'SET DE LAPAROSCOPIA Nº 1', 'TotalPiezas' => 25],
        ['Nombre' => 'SET DE LAPARASCOPIA Nº 2', 'TotalPiezas' => 26],
        ['Nombre' => 'SET DE LAPAROSCOPIA Nº3', 'TotalPiezas' => 25],
        ['Nombre' => 'SET DE FRENULECTOMIA Nº 1', 'TotalPiezas' => 8],
        ['Nombre' => 'SET DE FRENULECTOMIA Nº 2', 'TotalPiezas' => 8],
        ['Nombre' => 'SET DE CIRCUNCISION Nº 1', 'TotalPiezas' => 21],
        ['Nombre' => 'SET DE CIRCUNCISION Nº 2', 'TotalPiezas' => 19],
        ['Nombre' => 'SET DE CIRUGIA MENOR Nº 1', 'TotalPiezas' => 29],
        ['Nombre' => 'SET DE CIRUGIA MENOR Nº 2', 'TotalPiezas' => 22],
        ['Nombre' => 'SET DE CIRUGIA MENOR Nº 3', 'TotalPiezas' => 30],
        ['Nombre' => 'SET DE  FLEBOTOMIA  Nº  1', 'TotalPiezas' => 20],
        ['Nombre' => 'SET DE FLEBOTOMIA  Nº  2', 'TotalPiezas' => 18],
        ['Nombre' => 'SET DE VASECTOMIA', 'TotalPiezas' => 23],
        ['Nombre' => 'SET DE VARICOCELE', 'TotalPiezas' => 28],
        ['Nombre' => 'SET DE CIRUGIA GINECO ABDOMINAL - ONCOLOGIA', 'TotalPiezas' => 74],
        ['Nombre' => 'SET DE MAMA', 'TotalPiezas' => 36],
        ['Nombre' => 'SET DE CABEZA Y CUELLO Nº 2', 'TotalPiezas' => 51],
        ['Nombre' => 'SET DE CABEZA Y CUELLO -ONCOLOGIA', 'TotalPiezas' => 34],
        ['Nombre' => 'SET CIRUGIA PLASTICA ONCOLOGICA', 'TotalPiezas' => 39],
        ['Nombre' => 'SET DE MAMA Y TEJIDOS BLANDOS', 'TotalPiezas' => 69],
        ['Nombre' => 'SET DE CIRUGIA PEDIATRICO', 'TotalPiezas' => 50],
        ['Nombre' => 'SET DE CIRUGIA MENOR PEDIATRICO Nº2', 'TotalPiezas' => 19],
        ['Nombre' => 'SET DE COLPORRAFIA Nº 1', 'TotalPiezas' => 43],
        ['Nombre' => 'SET DE COLPORRAFIA Nº 2', 'TotalPiezas' => 43],
        ['Nombre' => 'SET DE PEQUEÑOS FRAGMENTOS', 'TotalPiezas' => 49],
        ['Nombre' => 'SET DE GRANDES FRAGMENTOS', 'TotalPiezas' => 46],
        ['Nombre' => 'SET DE NEUROCIRUGIA BASICO Nº1', 'TotalPiezas' => 88],
        ['Nombre' => 'SET DE NEUROCIRUGIA BASICO Nº2', 'TotalPiezas' => 25],
        ['Nombre' => 'SET DE COLUMNA', 'TotalPiezas' => 26],
        ['Nombre' => 'SET DE COLUMNA CAJA -II', 'TotalPiezas' => 18],
        ['Nombre' => 'SET CIRUGIA ENDOSCOPICA NASAL (Setiembre de 2022)', 'TotalPiezas' => 7],
        ['Nombre' => 'SET DE TRAQUEOSTOMIA', 'TotalPiezas' => 20],
        ['Nombre' => 'SET PARA EXTRACCION DE CUERPO EXTRAÑO', 'TotalPiezas' => 11],
        ['Nombre' => 'SET DE HIPOFISIS', 'TotalPiezas' => 13],
        ['Nombre' => 'SET DE FIJACION CERVICAL ANTERIOR', 'TotalPiezas' => 26],
        ['Nombre' => 'SET DE MICROCIRUGIA', 'TotalPiezas' => 17],
        ['Nombre' => 'SET DE RINOSEPTOPLASTIA I', 'TotalPiezas' => 45],
        ['Nombre' => 'SET DE RINOSEPTOPLASTIA II', 'TotalPiezas' => 38],
        ['Nombre' => 'SET DE SEPTOPLASTIA Nº I', 'TotalPiezas' => 27],
        ['Nombre' => 'OFTALMOLOGIA- PTERIGION Nº 1', 'TotalPiezas' => 8],
        ['Nombre' => 'OFTALMOLOGIA-  PTERIGION Nº 2', 'TotalPiezas' => 10],
        ['Nombre' => 'SET DE DILATADORES URETRALES', 'TotalPiezas' => 15],
        ['Nombre' => 'SET FLEBOEXTRACTOR Nº 1', 'TotalPiezas' => 5],
        ['Nombre' => 'SET FLEBOEXTRACTOR Nº 2', 'TotalPiezas' => 5],
        ['Nombre' => 'SET FLEBOEXTRACTOR Nº 3', 'TotalPiezas' => 5],
        ['Nombre' => 'SET FLEBOEXTRACTOR Nº 4', 'TotalPiezas' => 5],
        ['Nombre' => 'SET VASCULAR Nº 1', 'TotalPiezas' => 4],
        ['Nombre' => 'SET VASCULAR Nº 2', 'TotalPiezas' => 4],
        ['Nombre' => 'SET DE FISTULA Nº 1', 'TotalPiezas' => 23],
        ['Nombre' => 'SET DE FISTULA Nº 2', 'TotalPiezas' => 23],
        ['Nombre' => 'SET DE TORAX GRANDE', 'TotalPiezas' => 55],
        ['Nombre' => 'SET DE TORAX MEDIANO', 'TotalPiezas' => 54],
        ['Nombre' => 'SET VASCULAR Nº 1', 'TotalPiezas' => 49],
        ['Nombre' => 'SET VASCULAR Nº 2', 'TotalPiezas' => 46],
        ['Nombre' => 'SET DE LEGRADO UTERINO Nº 1 PUERPERAL', 'TotalPiezas' => 10],
        ['Nombre' => 'SET DE LEGRADO UTERINO Nº 2 PUERPERAL', 'TotalPiezas' => 10],
    ];


    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {


            foreach ($this->datos as $dato) {
                DB::table('cqx_SetMateriales')->insert([
                    'Nombre'=>$dato['Nombre'],
                    'Conteniddo'=>null,
                    'TotalPiezas'=>$dato['TotalPiezas']
                ]);
            }
            
 
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        
        $nombres = array_column($this->datos,'Nombre');
        DB::table('cqx_SetMateriales')->whereIn('Nombre',$nombres)->delete();
    }
}
