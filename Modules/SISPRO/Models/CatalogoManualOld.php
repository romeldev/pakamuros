<?php

namespace Modules\SISPRO\Models;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Modules\SISPRO\Models\Maestra\Cpms;
use Modules\SISPRO\Models\Maestra\Cpt;

class CatalogoManualOld  {

    public $data = [
        'medicamentos' => [
            '00947',
            '00939',
            '03513',
            '00794',
            '00808',
            '00750',
            '01639',
            '01846',
            '01837',
            '01636',
            '01522',
            '01684',
            '01964',
            '03576',
            '02654',
            '02884',
            '02891',
            '03758',
            '04034',
            '04024',
            '04982',
            '03552',
            '05154',
            '05589',
            '05335',
            '05309',
            '03213',
            '03215',
            '00807',
            '02830',
            '02835',
            '35040',
            '00903',

            '02003',
            '41445',
            '05578',
            '05166',
            '04743',
            '0S001',
            '06232',
            '02641',
            '02752',
            '03713',
            '03710',
            '05731',
            '02354',
            '02312',
            '19891',
            '04677',
            '02728',
            '02523',
            '03595',
            '02788',
            '04503',
            '00091',
            '00904',
            '04696',
            '03758',
            '05253',
            '03519',
            '03536',
            '02922',
            '03735',
            '06111',
            '04365',
            '04291',
        ],

        'insumos' => [
            '10051',
            '10469',
            '22256',
            '10929',
            '16571',
            '10554',
            '16657',
            '11370',
            '11373',
            '17071',
            '10380',
            '15779',

            '16656',
            '11374',
            '37091',
            '08054',
            '22030',
            '22999',
            '16776',
            '12018',
            '12419',
            '30532',
            'BRACE',
            '26943',
        ],

        'procedimientos' => [
            '85014',
            '86900',
            '86901',
            '86592',
            '89055',
            '86703',
            '81005',
            '99231',
            '85018',
            '86000',
            '82947',
            '82465',
            '84478',
            '82565',
            '84526',
            '85002',
            '84450',
            '84460',
            '85590',
            '44951',
            '01987',
            '9919902',
            '59025',
            '76805',
            '76830',
            '76817',
            '76700',
            '76770',
            '76645',
            '59812',
            '93000',
            '80095',
            '59160',
            '58600',
            '49000',
            '58150',
            '99234',
            '85027',
            '99141',
            '99403',
            '99210',
            '99206',
            '99209',
            '84550',
            '87177',
            '11042',
            '82948',
            '77862',
            '82150',
            '83690',
            '99402',
            '99411',
            '87177',
            '76775',
            '76506',
            '84155',
            '82040',
            '82803.01',

            '36430',
            'CURAC',
            '86140',
            '85651',
            '80076',
            '82044',
            '87207',
            '86611',
            'SUTUR',
            '73000',
            '73620',
            '73090',
            '73030',
            '73550',
            '72080',
            '72100',
            '73120',
            '73060',
            '73560',
            '94640',
            '73510',
            '90782',
            '90784',
            '96365',
            '59813',
            '96900',
            '44950',
            '56740',
            '44962',
            '47600',
            '57452',
            '51702',
            '82247',
            '71020',
            '82248',
            '86706',
            '76880',
            '59514',
            '49491',
            '51700',
            '55720',
            '32421',
            '59409',
            '57520',
            '56740',
            '87087',
            '70250',
            '86922',
            '76856',
            '062',
            '92015',
            '87172',
            '47562',
            '44970',
            '90471',
            '99460',
            '29075',
            '99188.01',
        ],
    ];

    public function medicamentos()
    {
        $codigos = $this->data['medicamentos'];

        $items = CatalogoBienInsumo::whereIn('Codigo', $codigos)->get();
        
        $middle = (int) ceil(count($codigos) / 2);

        $data = [];

        for($i = 0; $i < $middle; $i++) {
            $codigo1 = $codigos[$i];
            $codigo2 = $codigos[$i+$middle];

            $data[] = [
                'Codigo' => $codigo1,
                'Producto' => $items->where('Codigo', $codigo1)->first(),
            ];
            $data[] = [
                'Codigo' => $codigo2,
                'Producto' => $items->where('Codigo', $codigo2)->first(),
            ];
        }

        return $data;
    }

    public function insumos()
    {
        $codigos = $this->data['insumos'];

        $items = CatalogoBienInsumo::whereIn('Codigo', $codigos)->get();

        $middle = (int) ceil(count($codigos) / 2);

        $data = [];

        for($i = 0; $i < $middle; $i++) {
            $codigo1 = $codigos[$i];
            $codigo2 = $codigos[$i+$middle];

            $data[] = [
                'Codigo' => $codigo1,
                'Producto' => $items->where('Codigo', $codigo1)->first(),
            ];
            $data[] = [
                'Codigo' => $codigo2,
                'Producto' => $items->where('Codigo', $codigo2)->first(),
            ];
        }

        return $data;
    }

    public function procedimientos()
    {
        $codigos = $this->data['procedimientos'];
     
        $items = CatalogoServicio::whereIn('Codigo', $codigos)->get();

        $middle = (int) ceil(count($codigos) / 2);

        $data = [];

        for($i = 0; $i < $middle; $i++) {
            $codigo1 = $codigos[$i];
            $codigo2 = $codigos[$i+$middle];

            $data[] = [
                'Codigo' => $codigo1,
                'Producto' => $items->where('Codigo', $codigo1)->first(),
            ];
            $data[] = [
                'Codigo' => $codigo2,
                'Producto' => $items->where('Codigo', $codigo2)->first(),
            ];
        }

        return $data;
    }
}
