@php
    $blockCounter = 1;
@endphp


@foreach ($hisAtenciones as $his)
    @php
        //$paciente = $his->Paciente;

        $Dia = $his->FechaIngreso->format('d');
        $puerpera = '';
        $Gestante = '';
        $IdFinanciamiento = $his->IdFinanciamiento;
        $Etnia = $his->IdEtnia;
        
        $ApellidosNombres = $his->ApellidoPaterno.' '.$his->ApellidoMaterno.' '.$his->PrimerNombre;
        $NroDocumento = $his->NroDocumento;
        $NroHistoria = $his->NroDocumento; //$paciente->NroHistoria;
        //dd($his->FechaNacimiento->format('d/m/Y'));
        $FechaNacimiento = $his->FechaNacimiento->format('d/m/Y');
        $IdCondicionGestante = $his->IdCondicionGestante;
        $FechaUltimaRegla = $his->FechaUltimaRegla ? $his->FechaUltimaRegla->format('d/m/Y') : '';

        $DistritoProcedencia = $his->DistritoProcedencia->Nombre
            .' ('.$his->DistritoProcedencia->Provincia->Nombre.')'
            .' ('.$his->DistritoProcedencia->Provincia->Departamento->Nombre.')';

        $CentroPoblado = '';

        $Edad = $his->Edad;
        $TipoEdad = $his->TipoEdad->Codigo;
        $TipoSexo = $his->Sexo->IdTipoSexo;

        /*if ($incuyeTriaje) {
            $Triaje = $his->AtencionCe;
        }*/
        


        $PC = $his->Pc; //$Triaje->TriajePerimCefalico ?? '';
        $Pab = $his->Pab; //$Triaje->TriajePab ?? '';;
        $P_Pa = '';
        $Peso = $his->Peso; //$Triaje->TriajePeso ?? '';
        $Talla = $his->Talla; // $Triaje->TriajeTalla ?? '';
        $Hb = $his->Hb;

        $FECHA_RESULTADO_HB = $his->FechaUltimoResultadoHb ? $his->FechaUltimoResultadoHb->format('d/m/Y') : null;


        $CondicionS = $his->IdTipoCondicionAlServicio;
        $CondicionE = $his->IdTipoCondicionALEstab;

        $atencionx = $his->IdAtencion;

        // 1	Nuevo
        // 2	Reingreso
        // 3	Continuador

        $descripLimit = 50;

    @endphp


    @foreach ($his->actividades->chunk(3) as $key => $_detalles)


        @if ($key == 0)
            @include('his::reports.his.block', [
                '_ApellidosNombres' => $ApellidosNombres,
                '_FechaNacimiento' => $FechaNacimiento,
                '_IdCondicionGestante' => $IdCondicionGestante,
                '_FechaUltimaRegla' => $FechaUltimaRegla,
        
                '_NroDocumento' => $NroDocumento,
                '_NroHistoria' => $NroHistoria,
                
                '_Financiamiento' => $IdFinanciamiento,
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
                '_FECHA_RESULTADO_HB' => $FECHA_RESULTADO_HB,
        
                '_CondicionS' => $CondicionS,
                '_CondicionE' => $CondicionE,
                '_detalles' => collect($_detalles),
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