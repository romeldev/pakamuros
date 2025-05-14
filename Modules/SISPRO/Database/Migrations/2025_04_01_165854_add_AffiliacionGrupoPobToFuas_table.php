<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddAffiliacionGrupoPobToFuasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('fuas', function (Blueprint $table) {
            if (!Schema::connection('sispro')->hasColumn('fuas', 'AfiliacionGrupoPob')) $table->string('AfiliacionGrupoPob')->nullable();
        });
        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->table('fuas', function (Blueprint $table) {
            if (Schema::connection('sispro')->hasColumn('fuas', 'AfiliacionGrupoPob')) $table->dropColumn('AfiliacionGrupoPob');
        });
    }

    public function seed()
    {
        ini_set('memory_limit', '-1');

        DB::connection('sispro')->table('fuas')->update([
            'AfiliacionGrupoPob' => null,
        ]);

        $fuas = DB::connection('sispro')->table('fuas as f')
            ->leftJoin(DB::raw('[SIGH_EXTERNA].[dbo].[SisFiliaciones] as a'), 'a.idSiasis', '=', 'f.idSiasis')
            ->whereNotNull('a.Payload')
            ->select('f.IdFua', 'a.Payload')
            ->get();

        $chunks = $fuas->chunk(1000);

        foreach($chunks as $chunk)
        {
            $updates = [];
            foreach($chunk as $fua)
            {
                $payload = json_decode($fua->Payload, true);
                $idFua = $fua->IdFua;
                $grupoPob = $payload['IdGrupoPoblacional'] ?? null;
                if($grupoPob) {
                    $updates[] = "UPDATE fuas SET AfiliacionGrupoPob = '$grupoPob' WHERE IdFua = $idFua";
                }
            }

            if(count($updates)) {
                $sql = implode(';', $updates);
                DB::connection('sispro')->statement($sql);
            }
        }
    }
}
