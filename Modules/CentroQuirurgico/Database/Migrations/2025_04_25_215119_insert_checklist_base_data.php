<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

class InsertChecklistBaseData extends Migration
{
    public function up()
    {
        // Insertar checklist y capturar su ID
        $idChecklist = DB::table('cqx_checklist')->insertGetId([
            'Titulo' => 'HOJA DE CHECKLIST DE HISTORIA CLÍNICA PARA PACIENTES PROGRAMADOS A CIRUGÍAS ELECTIVAS',
            'Tipo' => 'historias-clinicas',
            'Estado' => 1,
        ]);

        // Insertar secciones y capturar sus IDs
        $idSeccionPrequirurgico = DB::table('cqx_seccion_checklist')->insertGetId([
            'Nombre' => 'PREQUIRURGICO',
            'Estado' => 1,
        ]);

        $idSeccionFormatos = DB::table('cqx_seccion_checklist')->insertGetId([
            'Nombre' => 'FORMATOS',
            'Estado' => 1,
        ]);

        $idSeccionRecetas = DB::table('cqx_seccion_checklist')->insertGetId([
            'Nombre' => 'RECETAS',
            'Estado' => 1,
        ]);

        // Insertar ítems
        $idItem1 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Constancia de deposito de sangre',
            'IdSeccion' => null,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem2 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Comprobante de pago de la cirugía',
            'IdSeccion' => null,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem3 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Exámenes de laboratorio',
            'IdSeccion' => $idSeccionPrequirurgico,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem4 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Electrocardiograma',
            'IdSeccion' => $idSeccionPrequirurgico,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem5 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Riesgo quirúrgico cardiológico o pediátrico',
            'IdSeccion' => $idSeccionPrequirurgico,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem6 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Evaluación por anestesiología',
            'IdSeccion' => $idSeccionPrequirurgico,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem7 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Situaciones especiales',
            'IdSeccion' => $idSeccionPrequirurgico,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem8 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Solicitud de sala de operaciones',
            'IdSeccion' => $idSeccionFormatos,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem9 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Orden de hospitalización',
            'IdSeccion' => $idSeccionFormatos,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem10 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Enfermedad actual',
            'IdSeccion' => $idSeccionFormatos,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem11 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Indicaciones prequirúrgicas',
            'IdSeccion' => $idSeccionFormatos,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem12 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Consentimiento informado de la cirugía',
            'IdSeccion' => $idSeccionFormatos,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem13 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Consentimiento informado de autorización de actividades de docencia',
            'IdSeccion' => $idSeccionFormatos,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem14 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Receta PRE SOP/Hospitalización',
            'IdSeccion' => $idSeccionRecetas,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem15 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Receta de Centro quirúrgico',
            'IdSeccion' => $idSeccionRecetas,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem16 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Receta de anestesio',
            'IdSeccion' => $idSeccionRecetas,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem17 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Receta especial de fentanilo',
            'IdSeccion' => $idSeccionRecetas,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem18 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Recetas para cesárea',
            'IdSeccion' => $idSeccionRecetas,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        $idItem19 = DB::table('cqx_item_checklist')->insertGetId([
            'Nombre' => 'Receta para cirugías laparoscópicas',
            'IdSeccion' => $idSeccionRecetas,
            'IdChecklist' => $idChecklist,
            'Estado' => 1,
        ]);

        // Insertar subitems del item 3 (Exámenes de laboratorio)
        DB::table('cqx_subitems_checklist')->insert([
            ['Nombre' => 'Hemograma completo', 'IdItem' => $idItem3, 'Estado' => 1],
            ['Nombre' => 'Grupo y factor', 'IdItem' => $idItem3, 'Estado' => 1],
            ['Nombre' => 'T° de coagulación y sangría', 'IdItem' => $idItem3, 'Estado' => 1],
            ['Nombre' => 'Glucosa', 'IdItem' => $idItem3, 'Estado' => 1],
            ['Nombre' => 'Urea', 'IdItem' => $idItem3, 'Estado' => 1],
            ['Nombre' => 'Creatinina', 'IdItem' => $idItem3, 'Estado' => 1],
            ['Nombre' => 'Orina completo', 'IdItem' => $idItem3, 'Estado' => 1],
            ['Nombre' => 'VIH', 'IdItem' => $idItem3, 'Estado' => 1],
            ['Nombre' => 'Hepatitis B', 'IdItem' => $idItem3, 'Estado' => 1],
            ['Nombre' => 'Sífilis - RPR', 'IdItem' => $idItem3, 'Estado' => 1],
        ]);

        // Insertar subitems del item 7 (Situaciones especiales)
        DB::table('cqx_subitems_checklist')->insert([
            ['Nombre' => 'Riesgo neumológico', 'IdItem' => $idItem7, 'Estado' => 1],
            ['Nombre' => 'Ecografía', 'IdItem' => $idItem7, 'Estado' => 1],
            ['Nombre' => 'Rayos x', 'IdItem' => $idItem7, 'Estado' => 1],
            ['Nombre' => 'Otros', 'IdItem' => $idItem7, 'Estado' => 1],
        ]);
    }

    public function down()
    {
        DB::table('cqx_subitems_checklist')->truncate();
        DB::table('cqx_item_checklist')->truncate();
        DB::table('cqx_seccion_checklist')->truncate();
        DB::table('cqx_checklist')->truncate();
    }
}
