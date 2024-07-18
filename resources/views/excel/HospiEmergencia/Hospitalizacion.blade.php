<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            {{-- colspan="{{ count((array) $produccion[0]) }}" --}}
            <th  style="font-weight: bold;text-align: center;">HOSPITALIZACIÓN  </th>
        </tr>
        <tr>
        
            <th style="font-weight: bold;">RENIPRESS</th>
            <th style="font-weight: bold;">E_UBIG</th>
            <th style="font-weight: bold;">E_CDPTO</th>
            <th style="font-weight: bold;">E_CPROV</th>
            <th style="font-weight: bold;">E_CDIST</th>
            <th style="font-weight: bold;">COD_DISA</th>
            <th style="font-weight: bold;">COD_RED</th>
            <th style="font-weight: bold;">COD_MRED</th>
            <th style="font-weight: bold;">NUMHC</th>
            <th style="font-weight: bold;">NOMBRES</th>
            <th style="font-weight: bold;">APELLIDOS</th>
            <th style="font-weight: bold;">DOC_IDEN</th>
            <th style="font-weight: bold;">ETNIA</th>
            <th style="font-weight: bold;">SEXO</th>
            <th style="font-weight: bold;">EDAD</th>
            <th style="font-weight: bold;">TIPOEDAD</th>
            <th style="font-weight: bold;">UBIG_RESHA</th>
            <th style="font-weight: bold;">CDPTO</th>
            <th style="font-weight: bold;">CPROV</th>
            <th style="font-weight: bold;">CDIST</th>
            <th style="font-weight: bold;">FECING</th>
            <th style="font-weight: bold;">FECEGR</th>
            <th style="font-weight: bold;">TOTALEST</th>
            <th style="font-weight: bold;">UPS</th>
            <th style="font-weight: bold;">CONDICION</th>
            <th style="font-weight: bold;">FINANCIA</th>
            <th style="font-weight: bold;">CODDIAG1</th>
            <th style="font-weight: bold;">CODDIAG2</th>
            <th style="font-weight: bold;">CODDIAG3</th>
            <th style="font-weight: bold;">CODDIAG4</th>
            <th style="font-weight: bold;">CEMORB1</th>
            <th style="font-weight: bold;">CEMORB2</th>
            <th style="font-weight: bold;">CODCPT1</th>
            <th style="font-weight: bold;">CODCPT2</th>
            <th style="font-weight: bold;">CODCPT3</th>
            <th style="font-weight: bold;">CODCPT4</th>
            <th style="font-weight: bold;">ESTADIO</th>
            <th style="font-weight: bold;">VALOR_T</th>
            <th style="font-weight: bold;">VALOR_N</th>
            <th style="font-weight: bold;">VALOR_M</th>
            <th style="font-weight: bold;">TRATAMIENTO</th>
            <th style="font-weight: bold;">PROF_PARTO</th>
            <th style="font-weight: bold;">FECPARTO</th>
            <th style="font-weight: bold;">RNVIVO</th>
            <th style="font-weight: bold;">RNMUERTO</th>
            <th style="font-weight: bold;">CODPSAL</th>
            <th style="font-weight: bold;">FECHAREG</th>
            <th style="font-weight: bold;">ESTADO</th>
           
        </tr>
    </thead>
    <tbody>
        @if (count($produccion)>0)

        @foreach ($produccion as $prod)
        <tr>
         
            <td>{{ $prod->RENIPRESS}}</td>
            <td>{{ $prod->E_UBIG}}</td>
            <td>{{ $prod->E_CDPTO}}</td>
            <td>{{ $prod->E_CPROV}}</td>
            <td>{{ $prod->E_CDIST}}</td>

            <td>{{ $prod->COD_DISA}}</td>
           <td>{{ $prod->COD_RED}}</td>
            <td>{{ $prod->COD_MRED}}</td>
            <td>{{ $prod->NUMHC}}</td>
            <td>{{ $prod->NOMBRES}}</td>
            <td>{{ $prod->APELLIDOS}}</td>
            <td>{{ $prod->DOC_IDEN}}</td>
            <td>{{ $prod->ETNIA}}</td>
            <td>{{ $prod->SEXO}}</td>
            <td>{{ $prod->EDAD}}</td>
            <td>{{ $prod->TIPOEDAD}}</td>
           <td>{{ $prod->UBIG_RESHA}}</td>
           <td>{{ $prod->CDPTO}}</td>
           <td>{{ $prod->CPROV}}</td>
           <td>{{ $prod->CDIST}}</td>
           <td>{{ $prod->FECING}}</td>
            <td>{{ $prod->FECEGR}}</td>
            <td>{{ $prod->TOTALEST}}</td>
            <td>{{ $prod->UPS}}</td>
            <td>{{ $prod->CONDICION}}</td>
            <td>{{ $prod->FINANCIA}}</td>
            <td>{{ $prod->CODDIAG1}}</td>
            <td>{{ $prod->CODDIAG2}}</td>
            <td>{{ $prod->CODDIAG3}}</td>
            <td>{{ $prod->CODDIAG4}}</td>

            <td>{{ $prod->CEMORB1}}</td>
            <td>{{ $prod->CEMORB2}}</td>
            <td>{{ $prod->CODCPT1}}</td>
            <td>{{ $prod->CODCPT2}}</td>
            <td>{{ $prod->CODCPT3}}</td>
            <td>{{ $prod->CODCPT4}}</td>
            <td>{{ $prod->ESTADIO}}</td>
            <td>{{ $prod->VALOR_T}}</td>
            <td>{{ $prod->VALOR_N}}</td>
            <td>{{ $prod->VALOR_M}}</td>
            <td>{{ $prod->TRATAMIENTO}}</td>
            <td>{{ $prod->PROF_PARTO}}</td>
            <td>{{ $prod->FECPARTO}}</td>
            <td>{{ $prod->RNVIVO}}</td>
            <td>{{ $prod->RNMUERTO}}</td>
            <td>{{ $prod->CODPSAL}}</td>
            <td>{{ $prod->FECHAREG}}</td>
            <td>{{ $prod->ESTADO}}</td>
           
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
