<!DOCTYPE html>
<html>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
@php($headerPage = getDatosEncabezadoPdf())
<head>
    <script>
        function subst() {
            var vars = {};
            var x = document.location.search.substring(1).split('&');
            for (var i in x) {
                var z = x[i].split('=', 2);
                vars[z[0]] = unescape(z[1]);
            }
            var x = ['frompage', 'topage', 'page', 'webpage', 'section', 'subsection', 'subsubsection'];
            for (var i in x) {
                var y = document.getElementsByClassName(x[i]);
                for (var j = 0; j < y.length; ++j) y[j].textContent = vars[x[i]];
            }
        }
    </script>
</head>

<body onload="subst()">
    <header>
        <table width="100%">
            <tr class="">
                <td width="15%" rowspan="3" class="border-bottom">
                    {{-- <img src="{{ asset('img/hosp-svg.jpg') }}" alt="" style="width: 120px; height: 40px;"> --}}
                    <img src="{{imgInLine('img/hosp-svg.jpg')}}" alt="" style="width: 120px; height: 40px;">
                </td>
                <td width="70%" class="text-center border-bottom">
                    <strong class="title">{{ $headerPage->nombre_establecimiento }}</strong> <br>
                    <span class="">RUC: {{ $headerPage->ruc }}</span> <br>
                    <span class="">{{ $headerPage->direccion }}</span> <br>
                </td>
                <td width="15%" class="border-bottom mr-0">
                    <span>{{ date('d-m-Y') }}</span> <br>
                    <span>{{ date('H:i A') }}</span> <br>
                    <span><span class="page"></span> de <span class="topage"></span></span>
                </td>
            </tr>
        </table>
    </header>

</body>
