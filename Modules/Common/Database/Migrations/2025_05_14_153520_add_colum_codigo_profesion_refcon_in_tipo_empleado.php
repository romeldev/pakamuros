<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Common\Models\TipoEmpleado;

class AddColumCodigoProfesionRefconInTipoEmpleado extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('TiposEmpleado', function (Blueprint $table) {
            $table->string('CodigoProfesionRefcon',4)->nullable();
        });

        $this->updateData();

    }

    public function down()
    {
        Schema::connection('sigh')->table('TiposEmpleado', function (Blueprint $table) {
            $table->dropColumn('CodigoProfesionRefcon');
        });
    }

    public function updateData(){
        TipoEmpleado::where('IdTipoEmpleado', 219)->update(['CodigoProfesionRefcon'=>'01']);
        TipoEmpleado::where('IdTipoEmpleado', 111)->update(['CodigoProfesionRefcon'=>'02']);
        TipoEmpleado::where('IdTipoEmpleado', 220)->update(['CodigoProfesionRefcon'=>'03']);
        TipoEmpleado::where('IdTipoEmpleado', 113)->update(['CodigoProfesionRefcon'=>'04']);
        TipoEmpleado::where('IdTipoEmpleado', 108)->update(['CodigoProfesionRefcon'=>'05']);
        TipoEmpleado::where('IdTipoEmpleado', 105)->update(['CodigoProfesionRefcon'=>'06']);
        TipoEmpleado::where('IdTipoEmpleado', 221)->update(['CodigoProfesionRefcon'=>'07']);
        TipoEmpleado::where('IdTipoEmpleado', 115)->update(['CodigoProfesionRefcon'=>'08']);
        TipoEmpleado::where('IdTipoEmpleado', 120)->update(['CodigoProfesionRefcon'=>'09']);
        TipoEmpleado::where('IdTipoEmpleado', 102)->update(['CodigoProfesionRefcon'=>'10']);
        TipoEmpleado::where('IdTipoEmpleado', 116)->update(['CodigoProfesionRefcon'=>'11']);
        TipoEmpleado::where('IdTipoEmpleado', 117)->update(['CodigoProfesionRefcon'=>'12']);
        TipoEmpleado::where('IdTipoEmpleado', 114)->update(['CodigoProfesionRefcon'=>'13']);
        TipoEmpleado::where('IdTipoEmpleado', 125)->update(['CodigoProfesionRefcon'=>'14']);
        TipoEmpleado::where('IdTipoEmpleado', 222)->update(['CodigoProfesionRefcon'=>'15']);
        TipoEmpleado::whereIn('IdTipoEmpleado', [232,118])->update(['CodigoProfesionRefcon'=>'16']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'17']);
        TipoEmpleado::where('IdTipoEmpleado', 119)->update(['CodigoProfesionRefcon'=>'18']);
        TipoEmpleado::where('IdTipoEmpleado', 109)->update(['CodigoProfesionRefcon'=>'19']);
        TipoEmpleado::where('IdTipoEmpleado', 223)->update(['CodigoProfesionRefcon'=>'20']);
        TipoEmpleado::where('IdTipoEmpleado', 224)->update(['CodigoProfesionRefcon'=>'21']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'22']);
        TipoEmpleado::where('IdTipoEmpleado', 28)->update(['CodigoProfesionRefcon'=>'23']);
        TipoEmpleado::where('IdTipoEmpleado', 26)->update(['CodigoProfesionRefcon'=>'24']);
        TipoEmpleado::where('IdTipoEmpleado', 225)->update(['CodigoProfesionRefcon'=>'25']);
        TipoEmpleado::where('IdTipoEmpleado', 36)->update(['CodigoProfesionRefcon'=>'26']);
        TipoEmpleado::where('IdTipoEmpleado', 227)->update(['CodigoProfesionRefcon'=>'27']);
        TipoEmpleado::where('IdTipoEmpleado', 35)->update(['CodigoProfesionRefcon'=>'28']);
        TipoEmpleado::where('IdTipoEmpleado', 19)->update(['CodigoProfesionRefcon'=>'29']);
        TipoEmpleado::where('IdTipoEmpleado', 55)->update(['CodigoProfesionRefcon'=>'30']);
        TipoEmpleado::where('IdTipoEmpleado', 11)->update(['CodigoProfesionRefcon'=>'31']);
        TipoEmpleado::where('IdTipoEmpleado', 228)->update(['CodigoProfesionRefcon'=>'32']);
        TipoEmpleado::where('IdTipoEmpleado', 5)->update(['CodigoProfesionRefcon'=>'33']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'34']);
        TipoEmpleado::whereIn('IdTipoEmpleado', [46,47])->update(['CodigoProfesionRefcon'=>'35']);
        TipoEmpleado::whereIn('IdTipoEmpleado', [50,51,54])->update(['CodigoProfesionRefcon'=>'36']);
        TipoEmpleado::whereIn('IdTipoEmpleado', [213,233])->update(['CodigoProfesionRefcon'=>'37']);
        TipoEmpleado::where('IdTipoEmpleado', 229)->update(['CodigoProfesionRefcon'=>'38']);
        TipoEmpleado::where('IdTipoEmpleado', 230)->update(['CodigoProfesionRefcon'=>'39']);
        TipoEmpleado::whereIn('IdTipoEmpleado', [6,8,215])->update(['CodigoProfesionRefcon'=>'40']);

        TipoEmpleado::whereIn('IdTipoEmpleado', [7,9,10,41,42,43,44,45,48,49,52,53,200,204,206,217,244])->update(['CodigoProfesionRefcon'=>'41']);
        TipoEmpleado::where('TipoEmpleadoHis','42')->update(['CodigoProfesionRefcon'=>'42']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'43']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'44']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'45']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'46']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'47']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'48']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'49']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'50']);

        TipoEmpleado::whereIn('IdTipoEmpleado', [121,122,123])->update(['CodigoProfesionRefcon'=>'51']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'52']);
        TipoEmpleado::where('IdTipoEmpleado', 212)->update(['CodigoProfesionRefcon'=>'53']);
        TipoEmpleado::where('IdTipoEmpleado', 101)->update(['CodigoProfesionRefcon'=>'54']);
        TipoEmpleado::where('IdTipoEmpleado', 15)->update(['CodigoProfesionRefcon'=>'55']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'56']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'57']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'58']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'59']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'60']);

        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'61']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'62']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'63']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'64']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'65']);
        //TipoEmpleado::where('IdTipoEmpleado', )->update(['CodigoProfesionRefcon'=>'66']);

        



    }
}
