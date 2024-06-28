@php
    $blockCounter = 1;
@endphp


@foreach ($atenciones as $atencion)
    @php
        $paciente = $atencion->Paciente;

        $Dia = $atencion->FechaIngreso->format('d');
        $puerpera = '';
        $Gestante = '';
        $Financiamiento = $atencion->IdFormaPago;
        $Etnia = $paciente->IdEtnia;
        
        $ApellidosNombres = $paciente->ApellidosNombres;
        $NroDocumento = $paciente->NroDocumento;
        $NroHistoria = $paciente->NroHistoria;
        $FechaNacimiento = $paciente->FechaNacimiento->format('d/m/Y');

        $DistritoProcedencia = $paciente->DistritoProcedencia->Nombre
            .' ('.$paciente->DistritoProcedencia->Provincia->Nombre.')'
            .' ('.$paciente->DistritoProcedencia->Provincia->Departamento->Nombre.')';

        $CentroPoblado = '';

        $Edad = $atencion->Edad;
        $TipoEdad = $atencion->TipoEdad->Codigo;
        $TipoSexo = $paciente->Sexo->IdTipoSexo;

        $Triaje = $atencion->AtencionCe;


        $PC = '';
        $Pab = '';
        $P_Pa = '';
        $Peso = $Triaje->TriajePeso;
        $Talla = $Triaje->TriajeTalla;
        $Hb = '';


        $CondicionS = $atencion->IdTipoCondicionAlServicio;
        $CondicionE = $atencion->IdTipoCondicionALEstab;

        // 1	Nuevo
        // 2	Reingreso
        // 3	Continuador


        $detalles = collect([]);

        $counter = 1;

        foreach ($atencion->AtencionDiagnosticos as $key => $dx) {
            $item = (object) [
                'Orden' => $counter,
                'Descripcion' => $dx->Diagnostico->Descripcion,
                'TipoP' => $dx->SubClasificacionDx->Codigo=='P'? 'X': '',
                'TipoD' => $dx->SubClasificacionDx->Codigo=='D'? 'X': '',
                'TipoR' => $dx->SubClasificacionDx->Codigo=='R'? 'X': '',
                'Lab1' => '',
                'Lab2' => '',
                'Lab3' => '',
                'Codigo' => $dx->Diagnostico->Codigo,
            ];
            $detalles->push($item);
            $counter++;
        }

        if($incluyeCpt) {
            foreach ($atencion->RecetasDetallesServ as $key => $detalleServ) {
                $item = (object) [
                    'Orden' => $counter,
                    'Descripcion' => $detalleServ->Item->Nombre,
                    'TipoP' => '',
                    'TipoD' => '',
                    'TipoR' => '',
                    'Lab1' => '',
                    'Lab2' => '',
                    'Lab3' => '',
                    'Codigo' => $detalleServ->Item->Codigo,
                ];
                $detalles->push($item);
                $counter++;
            }
    
            foreach ($atencion->RecetasDetallesServ as $key => $detalleServ) {
                $item = (object) [
                    'Orden' => $counter,
                    'Descripcion' => $detalleServ->Item->Nombre,
                    'TipoP' => '',
                    'TipoD' => '',
                    'TipoR' => '',
                    'Lab1' => '',
                    'Lab2' => '',
                    'Lab3' => '',
                    'Codigo' => $detalleServ->Item->Codigo,
                ];
                $detalles->push($item);
                $counter++;
            }
        }


        $descripLimit = 130;//50;


    @endphp


    @foreach ($detalles->chunk(6) as $key => $_detalles)

        @if ($key == 0)
            @include('consultaexterna::reports.his.block', [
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
                //'_atencion'  => $atencionx, 
            ])
        @else
            @include('consultaexterna::reports.his.block', [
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