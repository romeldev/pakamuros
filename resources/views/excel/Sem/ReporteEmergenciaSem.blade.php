<!-- Styles -->
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            {{-- colspan="{{ count((array) $produccion[0]) }}" --}}
            <th  style="font-weight: bold;text-align: center;">REPORTE SEM EMERGENCIAS  </th>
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
            <th style="font-weight: bold;">NOMB</th>
            <th style="font-weight: bold;">APELL</th>
            <th style="font-weight: bold;">DIRECC</th>
            <th style="font-weight: bold;">UBIG_RESHA</th>
            <th style="font-weight: bold;">UBIG_PROCE</th>
            <th style="font-weight: bold;">ACOMPANA</th>
            <th style="font-weight: bold;">ADOC_IDEN</th>
            <th style="font-weight: bold;">MOTATEN</th>
            <th style="font-weight: bold;">SITOCURREN</th>
            <th style="font-weight: bold;">UPS</th>
            <th style="font-weight: bold;">CODDIAG1</th>
            <th style="font-weight: bold;">TIPDIAG1</th>
            <th style="font-weight: bold;">CODDIAG2</th>
            <th style="font-weight: bold;">TIPDIAG2</th>
            <th style="font-weight: bold;">CODDIAG3</th>
            <th style="font-weight: bold;">TIPDIAG3</th>
            <th style="font-weight: bold;">CODDIAG4</th>
            <th style="font-weight: bold;">TIPDIAG4</th>
            <th style="font-weight: bold;">CODCPT1</th>
            <th style="font-weight: bold;">CODCPT2</th>
            <th style="font-weight: bold;">CODCPT3</th>
            <th style="font-weight: bold;">CODCPT4</th>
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
            <th style="font-weight: bold;">OCODDIAG1</th>
            <th style="font-weight: bold;">OCODDIAG2</th>
            <th style="font-weight: bold;">FECHAREG</th>
            <th style="font-weight: bold;">ESTADO</th>
            <th style="font-weight: bold;">PRIORIDAD</th>
            <th style="font-weight: bold;">FORM_ING</th>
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
            <td>{{ $prod->NOMB}}</td>
            <td>{{ $prod->APELL}}</td>
            <td>{{ $prod->DIRECC}}</td>
            <td>{{ $prod->UBIG_RESHA}}</td>
            <td>{{ $prod->UBIG_PROCE}}</td>
            <td>{{ $prod->ACOMPANA}}</td>
            <td>{{ $prod->ADOC_IDEN}}</td>
            <td>{{ $prod->MOTATEN}}</td>
            <td>{{ $prod->SITOCURREN}}</td>
            <td>{{ $prod->UPS}}</td>
            <td>{{ $prod->CODDIAG1}}</td>
            <td>{{ $prod->TIPDIAG1}}</td>
            <td>{{ $prod->CODDIAG2}}</td>
            <td>{{ $prod->TIPDIAG2}}</td>
            <td>{{ $prod->CODDIAG3}}</td>
            <td>{{ $prod->TIPDIAG3}}</td>
            <td>{{ $prod->CODDIAG4}}</td>
            <td>{{ $prod->TIPDIAG4}}</td>
            <td>{{ $prod->CODCPT1}}</td>
            <td>{{ $prod->CODCPT2}}</td>
            <td>{{ $prod->CODCPT3}}</td>
            <td>{{ $prod->CODCPT4}}</td>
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
            <td>{{ $prod->OCODDIAG1}}</td>
            <td>{{ $prod->OCODDIAG2}}</td>
            <td>{{ $prod->FECHAREG}}</td>
            <td>{{ $prod->ESTADO}}</td>
            <td>{{ $prod->PRIORIDAD}}</td>
            <td>{{ $prod->FORM_ING}}</td>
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
