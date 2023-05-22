<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Caja\Models\FactIdenDoc;

class CreateFactIdentityDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fact_identity_docs', function (Blueprint $table) {
            $table->string('id',2)->unique();
            $table->string('name');
            $table->integer('length');
            $table->boolean('exact_length');
            $table->boolean('active')->default(true);
            $table->string('type');
            $table->integer('sigh_doc_id')->nullable();
        });

        $seed = [
            ['sigh_doc_id' => null, 'id' => '0', 'name' => 'OTRO DOC.', 'length' => 15, 'exact_length' => false, 'type' => 'text', 'active' => false],
            ['sigh_doc_id' => null, 'id' => '6', 'name' => 'RUC', 'length' => 11, 'exact_length' => true, 'type' => 'number'],
            ['sigh_doc_id' => 1, 'id' => '1', 'name' => 'DNI', 'length' => 8, 'exact_length' => true, 'type' => 'number'],
            ['sigh_doc_id' => 2, 'id' => '4', 'name' => 'C.E.', 'length' => 12, 'exact_length' => false, 'type' => 'text'],
            ['sigh_doc_id' => 3, 'id' => '7', 'name' => 'PASAPORTE', 'length' => 12, 'exact_length' => false, 'type' => 'text'],
        ];

        foreach ($seed as $item) {
            FactIdenDoc::create($item);
        }

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fact_identity_docs');
    }
}
