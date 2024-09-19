<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HIS</title>
    {{-- <link rel="stylesheet" href="{{ asset('his/style.css') }}"> --}}
    {!! cssInLine('his/style.css') !!}
</head>
<body>
    <table style="page-break-inside: auto !important">
        <thead>
            <tr>
                <td>01</td>
                <td width="10px">02</td>
                <td width="20px">03</td>
                <td>04</td>
                <td>05</td>
                <td width="10px">06</td>
                <td width="20px">07</td>
                <td width="100px">08</td>
                <td width="25px">09</td>
                <td width="25px">10</td>
                <td width="25px">11</td>
                <td width="15px">12</td>
                <td width="15px">13</td>
                <td>14</td>
                <td width="30px">15</td>
                <td>16</td>
                <td>17</td>
                <td>18</td>
                <td width="100px">19</td>
                <td width="20px">20</td>
                <td width="40px">21</td>
                <td>22</td>
                <td>23</td>
                <td>24</td>
                <td>25</td>
                <td>26</td>
                <td>27</td>
                <td width="30px">28</td>
            </tr>

            @include('consultaexterna::reports.his.his0')
            @include('consultaexterna::reports.his.his1')
        </thead>

        @include('consultaexterna::reports.his.his2')
        @include('consultaexterna::reports.his.his3')
    </table>
</body>
</html>
