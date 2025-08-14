<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarItem;
use App\Models\Authorization\RolItem;

class CreateRISProgramacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ListBarItem::generate(1900, 'ImagProgramacion', 'Programación de estudios');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        RolItem::whereHas('item', function ($query) {
            $query->where('Clave', 'ImagProgramacion');
        })->delete();
        ListBarItem::remove(1900, 'ImagProgramacion');
    }
}
