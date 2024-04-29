@php
    $blockCounter = 1;

    function buscarDX($diagnosticos, $idDx){
        $diagnostico = $diagnosticos->first(function ($dx) use ($idDx) {
                        return $dx->IdDiagnostico == $idDx;
                    });
        return $diagnostico;
    }
@endphp


@foreach ($atenciones as $atencion)
    @php
        $paciente = $atencion->Paciente;

        $Dia = $atencion->FechaIngreso->format('d');
        $puerpera = '';
        $Gestante = '';
        $Financiamiento = $atencion->IdFormaPago;
        $Etnia = $paciente->Etnia->IdEtniaSis;
        
        $ApellidosNombres = $paciente->ApellidosNombres;
        $NroDocumento = $paciente->NroDocumento;
        $NroHistoria = $paciente->NroDocumento; //$paciente->NroHistoria;
        $FechaNacimiento = $paciente->FechaNacimiento->format('d/m/Y');

        $DistritoProcedencia = $paciente->DistritoProcedencia->Nombre
            .' ('.$paciente->DistritoProcedencia->Provincia->Nombre.')'
            .' ('.$paciente->DistritoProcedencia->Provincia->Departamento->Nombre.')';

        $CentroPoblado = '';

        $Edad = $atencion->Edad;
        $TipoEdad = $atencion->TipoEdad->Codigo;
        $TipoSexo = $paciente->Sexo->IdTipoSexo;

        if ($incuyeTriaje) {
            $Triaje = $atencion->AtencionCe;
        }
        


        $PC = '';
        $Pab = '';
        $P_Pa = '';
        $Peso = $Triaje->TriajePeso ?? '';
        $Talla = $Triaje->TriajeTalla ?? '';
        $Hb = '';


        $CondicionS = $atencion->IdTipoCondicionAlServicio;
        $CondicionE = $atencion->IdTipoCondicionALEstab;

        $atencionx = $atencion->IdAtencion;

        // 1	Nuevo
        // 2	Reingreso
        // 3	Continuador


        $detalles = collect([]);

        $counter = 1;
        $orden = 1;
        foreach ($atencion->AtencionDiagnosticos as $key => $dx) {
            $item = (object) [
                'Orden' => $counter,
                'Descripcion' => $dx->Diagnostico->Descripcion,
                'TipoP'     =>  $dx->SubClasificacionDx->Codigo=='P'? 'X': '',
                'TipoD'     =>  $dx->SubClasificacionDx->Codigo=='D'? 'X': '',
                'TipoR'     =>  $dx->SubClasificacionDx->Codigo=='R'? 'X': '',
                'Lab1'      =>  $dx->HisLab->Valor ?? '',
                'Lab2'      =>  $dx->HisLab2->Valor ?? '',
                'Lab3'      =>  $dx->HisLab3->Valor ?? '',
                'Codigo'    =>  $dx->Diagnostico->codigoCIEsinPto ,//$dx->Diagnostico->Codigo,
                //'Orden'     =>  $orden++,
            ];
            $detalles->push($item);
            $counter++;
        }

        if($incuyeOm) {

            foreach ($atencion->RecetasDetallesServ as $key => $detalleServ) {

                $diagnostico = buscarDX($atencion->AtencionDiagnosticos, $detalleServ->idDiagnostico);

                $item = (object) [
                    'Orden' => $counter,
                    'Descripcion'   => $detalleServ->Item->Nombre,
                    'TipoP'         => $diagnostico ? ($diagnostico->SubClasificacionDx->Codigo =='P'? 'X': '') : '',
                    'TipoD'         => $diagnostico ? ($diagnostico->SubClasificacionDx->Codigo =='D'? 'X': '') : '',
                    'TipoR'         => $diagnostico ? ($diagnostico->SubClasificacionDx->Codigo =='R'? 'X': '') : '',
                    'Lab1'          => '',
                    'Lab2'          => '',
                    'Lab3'          => '',
                    'Codigo' => $detalleServ->Item->Codigo,
                    //'Orden'     =>  $orden++,
                ];
                $detalles->push($item);
                $counter++;
            }
    
        }

        if ($incluyeCpt) { 

            foreach ($atencion->Procedimientos as $key => $procedimiento) {

                //$diagnostico = buscarDX($atencion->AtencionDiagnosticos, $procedimiento->IdDiagnostico);
                $subClasificacionDx = $procedimiento->SubClasificacionDx;

                $item = (object) [
                    'Orden' => $counter,
                    'Descripcion'   => $procedimiento->Producto->Nombre,
                    'TipoP'         => $subClasificacionDx ? ($subClasificacionDx->Codigo =='P'? 'X': '') : '',
                    'TipoD'         => $subClasificacionDx ? ($subClasificacionDx->Codigo =='D'? 'X': '') : '',
                    'TipoR'         => $subClasificacionDx ? ($subClasificacionDx->Codigo =='R'? 'X': '') : '',
                    'Lab1'          => $procedimiento->HisLab->Valor ?? '',
                    'Lab2'          => $procedimiento->HisLab2->Valor ?? '',
                    'Lab3'          => $procedimiento->HisLab3->Valor ?? '',
                    'Codigo'        => $procedimiento->Producto->Codigo,
                    //'Orden'         =>  $orden++,
                ];
                $detalles->push($item);
                $counter++;
            }
        }

        $descripLimit = 50;

    @endphp


    @foreach ($detalles->chunk(3) as $key => $_detalles)

        @if ($key == 0)
            @include('consultaexterna::reports.hisConfig.block', [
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
            @include('consultaexterna::reports.hisConfig.block', [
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