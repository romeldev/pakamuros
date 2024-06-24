<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            {{-- colspan="{{ count((array) $produccion[0]) }}" --}}
            <th  style="font-weight: bold;text-align: center;">PRODUCCIÓN  </th>
        </tr>
        <tr>
        
            <th style="font-weight: bold;">RENIPRESS</th>
            <th style="font-weight: bold;">E_UBIG</th>
            <th style="font-weight: bold;">COD_DISA</th>
            <th style="font-weight: bold;">COD_RED</th>
            <th style="font-weight: bold;">COD_MRED</th>
            <th style="font-weight: bold;">FECATE</th>
            <th style="font-weight: bold;">HORATE</th>
            <th style="font-weight: bold;">NUMHC</th>
            <th style="font-weight: bold;">DOC_IDEN</th>
            <th style="font-weight: bold;">ETNIA</th>
            <th style="font-weight: bold;">FINANCIA</th>
            <th style="font-weight: bold;">SEXO</th>
            <th style="font-weight: bold;">EDAD</th>
            <th style="font-weight: bold;">TIPOEDAD</th>
            <th style="font-weight: bold;">NOMBRES</th>
            <th style="font-weight: bold;">APELLIDOS</th>
            <th style="font-weight: bold;">DIRECC</th>
            <th style="font-weight: bold;">UBIG_RESHA</th>
            <th style="font-weight: bold;">UBIG_PROCE</th>
            <th style="font-weight: bold;">ACOMPANA</th>
            <th style="font-weight: bold;">MOTATEN</th>
            <th style="font-weight: bold;">UPS</th>
            <th style="font-weight: bold;">Diagnostico1</th>
            <th style="font-weight: bold;">denomicacionDiagnostico1</th>
            <th style="font-weight: bold;">Diagnostico2</th>
            <th style="font-weight: bold;">denomicacionDiagnostico2</th>
            <th style="font-weight: bold;">Diagnostico3</th>
            <th style="font-weight: bold;">denomicacionDiagnostico3</th>
            <th style="font-weight: bold;">Diagnostico4</th>
            <th style="font-weight: bold;">denomicacionDiagnostico4</th>
            <th style="font-weight: bold;">CONDICION</th>
            <th style="font-weight: bold;">FECEGR</th>
            <th style="font-weight: bold;">HOREGR</th>
            <th style="font-weight: bold;">DESTINO</th>
            <th style="font-weight: bold;">DES_EESS</th>
            <th style="font-weight: bold;">DES_UPS</th>
            <th style="font-weight: bold;">CODPSAL</th>
            <th style="font-weight: bold;">OBSERV</th>
            <th style="font-weight: bold;">OFECING</th>
            <th style="font-weight: bold;">OHORING</th>
            <th style="font-weight: bold;">OFECEGR</th>
            <th style="font-weight: bold;">OHOREGR</th>
            <th style="font-weight: bold;">TOTALEST</th>
            <th style="font-weight: bold;">OCAMA</th>
            <th style="font-weight: bold;">OCODPSAL</th>
            <th style="font-weight: bold;">OCODDIAG11</th>
            <th style="font-weight: bold;">FECHAREG</th>
            <th style="font-weight: bold;">ESTADO</th>
            <th style="font-weight: bold;">PRIORIDAD</th>
        </tr>
    </thead>
    <tbody>
        @if (count($produccion)>0)

        @foreach ($produccion as $prod)
        <tr>
         
            <td>{{ $prod->RENIPRESS}}</td>
            <td>{{ $prod->E_UBIG}}</td>
            <td>{{ $prod->COD_DISA}}</td>
            <td>{{ $prod->COD_RED}}</td>
            <td>{{ $prod->COD_MRED}}</td>
            <td>{{ $prod->FECATE}}</td>
           <td>{{ $prod->HORATE}}</td>
            <td>{{ $prod->NUMHC}}</td>
            <td>{{ $prod->DOC_IDEN}}</td>
            <td>{{ $prod->ETNIA}}</td>
            <td>{{ $prod->FINANCIA}}</td>
            <td>{{ $prod->SEXO}}</td>
            <td>{{ $prod->EDAD}}</td>
            <td>{{ $prod->TIPOEDAD}}</td>
            <td>{{ $prod->NOMBRES}}</td>
            <td>{{ $prod->APELLIDOS}}</td>
           <td>{{ $prod->DIRECC}}</td>
           <td>{{ $prod->UBIG_RESHA}}</td>
           <td>{{ $prod->UBIG_PROCE}}</td>
           <td>{{ $prod->ACOMPANA}}</td>
            <td>{{ $prod->MOTATEN}}</td>
            <td>{{ $prod->UPS}}</td>
            <td>{{ $prod->Diagnostico1}}</td>
            <td>{{ $prod->denominacionDiagnostico1}}</td>
            <td>{{ $prod->Diagnostico2}}</td>
            <td>{{ $prod->denominacionDiagnostico2}}</td>
            <td>{{ $prod->Diagnostico3}}</td>
            <td>{{ $prod->denominacionDiagnostico3}}</td>
            <td>{{ $prod->Diagnostico4}}</td>
            <td>{{ $prod->denominacionDiagnostico4}}</td>
            <td>{{ $prod->CONDICION}}</td>
            <td>{{ $prod->FECEGR}}</td>
            <td>{{ $prod->HOREGR}}</td>
            <td>{{ $prod->DESTINO}}</td>
            <td>{{ $prod->DES_EESS}}</td>
            <td>{{ $prod->DES_UPS}}</td>
            <td>{{ $prod->CODPSAL}}</td>
            <td>{{ $prod->OBSERV}}</td>
            <td>{{ $prod->OFECING}}</td>
            <td>{{ $prod->OHORING}}</td>
            <td>{{ $prod->OFECEGR}}</td>
            <td>{{ $prod->OHOREGR}}</td>
            <td>{{ $prod->TOTALEST}}</td>
            <td>{{ $prod->OCAMA}}</td>
            <td>{{ $prod->OCODPSAL}}</td>
            <td>{{ $prod->OCODDIAG11}}</td>
            <td>{{ $prod->FECHAREG}}</td>
            <td>{{ $prod->ESTADO}}</td>
            <td>{{ $prod->PRIORIDAD}}</td>
        </tr>
    @endforeach
            
        @endif
{{--  colspan="{{ count((array) $produccion[0]) }}"  --}}
        <tr>
            <th style="font-weight: bold;text-align: center;">REPORTE
                GENERADO POR: {{ Auth::user()->Nombres }} {{ Auth::user()->ApellidoPaterno }}
                {{ Auth::user()->ApellidoMaterno }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
        </tr>
    </tbody>
</table>
