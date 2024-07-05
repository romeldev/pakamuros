<?php

namespace Modules\Reporte\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Models\Establecimiento;
use Modules\Reporte\Models\Sem\AtencionEmergencia;
use Modules\Reporte\Models\Sem\Common;

class SemController extends Controller
{
    public function emergencias(Request $request)
    {

        $estab = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();

        $atenciones = AtencionEmergencia::query()
            ->whereDate('FechaEgreso', '>=', '01-05-2024')
            ->whereDate('FechaEgreso', '<=', '31-05-2024')
            ->with([
                'Paciente'
            ])
            ->get();

       
        $items = [];

        foreach($atenciones as $atencion)
        {
            $paciente = $atencion->Paciente;

            $IdTipoDocumento = in_array($atencion->Paciente->IdDocIdentidad, [1, 2, 3])? $atencion->Paciente->IdDocIdentidad: 0;

            $docIden = $atencion->Paciente->NroDocumento;

            $item = [];
            $item['RENIPRESS'] = fill($estab->Codigo, '0', 10);
            $item['E_UBIG'] = fill($estab->IdDistrito, '0', 6);
            $item['COD_DISA'] = fill($estab->CódigoDISA, '0', 2);
            $item['COD_RED'] = fill($estab->CodigoRed, '0', 2);
            $item['COD_MRED'] = fill($estab->CodigoMicrorred, '0', 2);
            $item['FECATE'] = $atencion->FechaIngreso->format('Ymd');
            $item['HORATE'] = $atencion->HoraIngreso;
            $item['NUMHC'] = fill($atencion->Paciente->NumeroArchivo, ' ', 15, false);
            $item['DOC_IDEN'] = $docIden;
            $item['ETNIA'] = fill($atencion->Paciente->Etnia->IdEtniaSis, '0', 2);

            $item['FINANCIA'] = $atencion->SemFinancia;
            $item['SEXO'] = $atencion->SemSexo;
            $item['EDAD'] = $atencion->SemEdad;
            $item['TIPOEDAD'] = $atencion->SemTipoEdad;
            $item['NOMB'] = $atencion->SemNomb;
            $item['APELL'] = $atencion->SemApell;
            $item['DIRECC'] = $atencion->SemDirecc;
            $item['UBIG_RESHA'] = $atencion->SemUbigResha;
            $item['UBIG_PROCE'] = $atencion->SemUbigProce;
            $item['ACOMPANA'] = $atencion->SemAcompana;

            $item['ADOC_IDEN'] = null;
            $item['MOTATEN'] = null;
            $item['SITOCURREN'] = null;
            $item['UPS'] = null;
            $item['CODDIAG1'] = null;
            $item['TIPDIAG1'] = null;
            $item['CODDIAG2'] = null;
            $item['TIPDIAG2'] = null;
            $item['CODDIAG3'] = null;
            $item['TIPDIAG3'] = null;
            
            $item['CODDIAG4'] = null;
            $item['CODCPT1'] = null;
            $item['CODCPT2'] = null;
            $item['CODCPT3'] = null;
            $item['CODCPT4'] = null;
            $item['CONDICION'] = null;
            $item['FECEGR'] = null;
            $item['HOREGR'] = null;
            $item['DESTINO'] = null;
            $item['DES_EESS'] = null;

            dd($item);

            $items[] = $item;
        }
        dd('emergencias sem', $items);
    }

    public function maestrasSem() {
        $tables['TiposDocumentos'] = [

        ];
    }
}
