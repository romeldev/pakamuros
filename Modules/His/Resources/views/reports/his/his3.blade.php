@php
    $blockCounter = 1;
@endphp


@foreach ($hisAtenciones as $his)
    @php
        //$paciente = $his->Paciente;

        $Dia = $his->FechaIngreso->format('d');
        $puerpera = '';
        $Gestante = '';
        $Financiamiento = $his->IdFormaPago;
        $Etnia = $his->Etnia->IdEtniaSis;
        
        $ApellidosNombres = $his->ApellidoPaterno.' '.$his->ApellidoMaterno.' '.$his->PrimerNombre;
        $NroDocumento = $his->NroDocumento;
        $NroHistoria = $his->NroDocumento; //$paciente->NroHistoria;
        //dd($his->FechaNacimiento->format('d/m/Y'));
        $FechaNacimiento = $his->FechaNacimiento->format('d/m/Y');

        $DistritoProcedencia = $his->DistritoProcedencia->Nombre
            .' ('.$his->DistritoProcedencia->Provincia->Nombre.')'
            .' ('.$his->DistritoProcedencia->Provincia->Departamento->Nombre.')';

        $CentroPoblado = '';

        $Edad = $his->Edad;
        $TipoEdad = $his->TipoEdad->Codigo;
        $TipoSexo = $his->Sexo->IdTipoSexo;

        if ($incuyeTriaje) {
            $Triaje = $his->AtencionCe;
        }
        


        $PC = '';
        $Pab = '';
        $P_Pa = '';
        $Peso = $Triaje->TriajePeso ?? '';
        $Talla = $Triaje->TriajeTalla ?? '';
        $Hb = '';


        $CondicionS = $his->IdTipoCondicionAlServicio;
        $CondicionE = $his->IdTipoCondicionALEstab;

        $atencionx = $his->IdAtencion;

        // 1	Nuevo
        // 2	Reingreso
        // 3	Continuador


        $detalles = collect([]);

        $counter = 1;
        //$orden = 1;
        foreach ($his->Diagnosticos as $key => $dx) {
            $item = (object) [
                'Orden' => $dx->Orden,
                'Descripcion' => $dx->Diagnostico->Descripcion,
                'TipoP'     =>  $dx->TipoDx=='P'? 'X': '',
                'TipoD'     =>  $dx->TipoDx=='D'? 'X': '',
                'TipoR'     =>  $dx->TipoDx=='R'? 'X': '',
                'Lab1'      =>  $dx->HisLab->Valor ?? '',
                'Lab2'      =>  $dx->HisLab2->Valor ?? '',
                'Lab3'      =>  $dx->HisLab3->Valor ?? '',
                'Codigo'    =>  $dx->Diagnostico->codigoCIEsinPto ,//$dx->Diagnostico->Codigo,
            ];
            $detalles->push($item);
            $counter++;
        }

        foreach ($his->Procedimientos as $key => $procedimiento) {

            //$diagnostico = buscarDX($atencion->AtencionDiagnosticos, $procedimiento->IdDiagnostico);
            $tipoDx = $procedimiento->TipoDx;

            $item = (object) [
                'Orden' => $procedimiento->Orden,
                'Descripcion'   => $procedimiento->Producto->Nombre,
                'TipoP'         => $tipoDx =='P'? 'X' : '',
                'TipoD'         => $tipoDx =='D'? 'X': '',
                'TipoR'         => $tipoDx =='R'? 'X': '',
                'Lab1'          => $procedimiento->HisLab->Valor ?? '',
                'Lab2'          => $procedimiento->HisLab2->Valor ?? '',
                'Lab3'          => $procedimiento->HisLab3->Valor ?? '',
                'Codigo'        => $procedimiento->Producto->Codigo,
            ];
            $detalles->push($item);
            $counter++;
        } ///

        foreach ($his->Procedimientos as $key => $procedimiento) {

//$diagnostico = buscarDX($atencion->AtencionDiagnosticos, $procedimiento->IdDiagnostico);
$tipoDx = $procedimiento->TipoDx;

$item = (object) [
    'Orden' => $procedimiento->Orden,
    'Descripcion'   => $procedimiento->Producto->Nombre,
    'TipoP'         => $tipoDx =='P'? 'X' : '',
    'TipoD'         => $tipoDx =='D'? 'X': '',
    'TipoR'         => $tipoDx =='R'? 'X': '',
    'Lab1'          => $procedimiento->HisLab->Valor ?? '',
    'Lab2'          => $procedimiento->HisLab2->Valor ?? '',
    'Lab3'          => $procedimiento->HisLab3->Valor ?? '',
    'Codigo'        => $procedimiento->Producto->Codigo,
];
$detalles->push($item);
$counter++;
} ///

foreach ($his->Procedimientos as $key => $procedimiento) {

//$diagnostico = buscarDX($atencion->AtencionDiagnosticos, $procedimiento->IdDiagnostico);
$tipoDx = $procedimiento->TipoDx;

$item = (object) [
    'Orden' => $procedimiento->Orden,
    'Descripcion'   => $procedimiento->Producto->Nombre,
    'TipoP'         => $tipoDx =='P'? 'X' : '',
    'TipoD'         => $tipoDx =='D'? 'X': '',
    'TipoR'         => $tipoDx =='R'? 'X': '',
    'Lab1'          => $procedimiento->HisLab->Valor ?? '',
    'Lab2'          => $procedimiento->HisLab2->Valor ?? '',
    'Lab3'          => $procedimiento->HisLab3->Valor ?? '',
    'Codigo'        => $procedimiento->Producto->Codigo,
];
$detalles->push($item);
$counter++;
} ///

foreach ($his->Procedimientos as $key => $procedimiento) {

//$diagnostico = buscarDX($atencion->AtencionDiagnosticos, $procedimiento->IdDiagnostico);
$tipoDx = $procedimiento->TipoDx;

$item = (object) [
    'Orden' => $procedimiento->Orden,
    'Descripcion'   => $procedimiento->Producto->Nombre,
    'TipoP'         => $tipoDx =='P'? 'X' : '',
    'TipoD'         => $tipoDx =='D'? 'X': '',
    'TipoR'         => $tipoDx =='R'? 'X': '',
    'Lab1'          => $procedimiento->HisLab->Valor ?? '',
    'Lab2'          => $procedimiento->HisLab2->Valor ?? '',
    'Lab3'          => $procedimiento->HisLab3->Valor ?? '',
    'Codigo'        => $procedimiento->Producto->Codigo,
];
$detalles->push($item);
$counter++;
} ///

foreach ($his->Procedimientos as $key => $procedimiento) {

//$diagnostico = buscarDX($atencion->AtencionDiagnosticos, $procedimiento->IdDiagnostico);
$tipoDx = $procedimiento->TipoDx;

$item = (object) [
    'Orden' => $procedimiento->Orden,
    'Descripcion'   => $procedimiento->Producto->Nombre,
    'TipoP'         => $tipoDx =='P'? 'X' : '',
    'TipoD'         => $tipoDx =='D'? 'X': '',
    'TipoR'         => $tipoDx =='R'? 'X': '',
    'Lab1'          => $procedimiento->HisLab->Valor ?? '',
    'Lab2'          => $procedimiento->HisLab2->Valor ?? '',
    'Lab3'          => $procedimiento->HisLab3->Valor ?? '',
    'Codigo'        => $procedimiento->Producto->Codigo,
];
$detalles->push($item);
$counter++;
} ///




        $detalles = $detalles->sortBy('Orden');
        $descripLimit = 50;

    @endphp


    @foreach ($detalles->chunk(3) as $key => $_detalles)

        @if ($key == 0)
            @include('his::reports.his.block', [
                '_ApellidosNombres' => $ApellidosNombres,
                '_FechaNacimiento' => $FechaNacimiento,
        
                '_NroDocumento' => $NroDocumento,
                '_NroHistoria' => $NroHistoria,
                
                '_Financiamiento' => $Financiamiento,
                '_Etnia' => $Etnia,
        
                '_Edad' => $Edad,
                '_TipoEdad' => $TipoEdad,
                '_TipoSexo' => $TipoSexo,
        
                '_DistritoProcedencia' => $DistritoProcedencia,
                '_CentroPoblado' => $CentroPoblado,
        
                '_PC' => $PC,
                '_Pab' => $Pab,
                '_P_Pa' => $P_Pa,
                '_Peso' => $Peso,
                '_Talla' => $Talla,
                '_Hb' => $Hb,
        
                '_CondicionS' => $CondicionS,
                '_CondicionE' => $CondicionE,
                '_detalles' => $_detalles->values(),
                'breakPage' => $blockCounter==13,
                '_atencion'  => $atencionx, 
            ])
        @else
            @include('his::reports.his.block', [
                '_detalles' => $_detalles->values(),
                'breakPage' => $blockCounter==13,
            ])
        @endif

        @php
            if ($blockCounter == 13) {
                $blockCounter = 1;
            }else {
                $blockCounter++;
            }
        @endphp

    @endforeach

   
    {{-- 13 bloques --}}
@endforeach