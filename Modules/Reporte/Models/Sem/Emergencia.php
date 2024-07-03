<?php

namespace Modules\Reporte\Models\Sem;

class Emergencia
{

    public $headers = [
        [
            "name" => "RENIPRESS",
            "type" => "character",
            "length" => 10,
            "precision" => 0,
        ],
        [
            "name" => "E_UBIG",
            "type" => "character",
            "length" => 6,
            "precision" => 0,
        ],
        [
            "name" => "COD_DISA",
            "type" => "character",
            "length" => 2,
            "precision" => 0,
        ],
        [
            "name" => "COD_RED",
            "type" => "character",
            "length" => 2,
            "precision" => 0,
        ],
        [
            "name" => "COD_MRED",
            "type" => "character",
            "length" => 2,
            "precision" => 0,
        ],
        [
            "name" => "FECATE",
            "type" => "date",
            "length" => 8,
            "precision" => 0,
        ],
        [
            "name" => "HORATE",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "NUMHC",
            "type" => "character",
            "length" => 15,
            "precision" => 0,
        ],
        [
            "name" => "DOC_IDEN",
            "type" => "character",
            "length" => 11,
            "precision" => 0,
        ],
        [
            "name" => "ETNIA",
            "type" => "character",
            "length" => 2,
            "precision" => 0,
        ],
        [
            "name" => "FINANCIA",
            "type" => "character",
            "length" => 2,
            "precision" => 0,
        ],
        [
            "name" => "SEXO",
            "type" => "character",
            "length" => 1,
            "precision" => 0,
        ],
        [
            "name" => "EDAD",
            "type" => "number",
            "length" => 3,
            "precision" => 0,
        ],
        [
            "name" => "TIPOEDAD",
            "type" => "character",
            "length" => 1,
            "precision" => 0,
        ],
        [
            "name" => "NOMB",
            "type" => "character",
            "length" => 50,
            "precision" => 0,
        ],
        [
            "name" => "APELL",
            "type" => "character",
            "length" => 50,
            "precision" => 0,
        ],
        [
            "name" => "DIRECC",
            "type" => "character",
            "length" => 100,
            "precision" => 0,
        ],
        [
            "name" => "UBIG_RESHA",
            "type" => "character",
            "length" => 6,
            "precision" => 0,
        ],
        [
            "name" => "UBIG_PROCE",
            "type" => "character",
            "length" => 6,
            "precision" => 0,
        ],
        [
            "name" => "ACOMPANA",
            "type" => "character",
            "length" => 50,
            "precision" => 0,
        ],
        [
            "name" => "ADOC_IDEN",
            "type" => "character",
            "length" => 11,
            "precision" => 0,
        ],
        [
            "name" => "MOTATEN",
            "type" => "character",
            "length" => 2,
            "precision" => 0,
        ],
        [
            "name" => "SITOCURREN",
            "type" => "character",
            "length" => 6,
            "precision" => 0,
        ],
        [
            "name" => "UPS",
            "type" => "character",
            "length" => 6,
            "precision" => 0,
        ],
        [
            "name" => "CODDIAG1",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "TIPDIAG1",
            "type" => "character",
            "length" => 1,
            "precision" => 0,
        ],
        [
            "name" => "CODDIAG2",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "TIPDIAG2",
            "type" => "character",
            "length" => 1,
            "precision" => 0,
        ],
        [
            "name" => "CODDIAG3",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "TIPDIAG3",
            "type" => "character",
            "length" => 1,
            "precision" => 0,
        ],
        [
            "name" => "CODDIAG4",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "TIPDIAG4",
            "type" => "character",
            "length" => 1,
            "precision" => 0,
        ],
        [
            "name" => "CODCPT1",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "CODCPT2",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "CODCPT3",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "CODCPT4",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "CONDICION",
            "type" => "character",
            "length" => 1,
            "precision" => 0,
        ],
        [
            "name" => "FECEGR",
            "type" => "date",
            "length" => 8,
            "precision" => 0,
        ],
        [
            "name" => "HOREGR",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "DESTINO",
            "type" => "character",
            "length" => 2,
            "precision" => 0,
        ],
        [
            "name" => "DES_EESS",
            "type" => "character",
            "length" => 10,
            "precision" => 0,
        ],
        [
            "name" => "DES_UPS",
            "type" => "character",
            "length" => 6,
            "precision" => 0,
        ],
        [
            "name" => "CODPSAL",
            "type" => "character",
            "length" => 11,
            "precision" => 0,
        ],
        [
            "name" => "OBSERV",
            "type" => "number",
            "length" => 1,
            "precision" => 0,
        ],
        [
            "name" => "OFECING",
            "type" => "date",
            "length" => 8,
            "precision" => 0,
        ],
        [
            "name" => "OHORING",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "OFECEGR",
            "type" => "date",
            "length" => 8,
            "precision" => 0,
        ],
        [
            "name" => "OHOREGR",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "TOTALEST",
            "type" => "number",
            "length" => 3,
            "precision" => 0,
        ],
        [
            "name" => "OCAMA",
            "type" => "character",
            "length" => 10,
            "precision" => 0,
        ],
        [
            "name" => "OCODPSAL",
            "type" => "character",
            "length" => 11,
            "precision" => 0,
        ],
        [
            "name" => "OCODDIAG1",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "OCODDIAG2",
            "type" => "character",
            "length" => 5,
            "precision" => 0,
        ],
        [
            "name" => "FECHAREG",
            "type" => "date",
            "length" => 8,
            "precision" => 0,
        ],
        [
            "name" => "ESTADO",
            "type" => "number",
            "length" => 1,
            "precision" => 0,
        ],
        [
            "name" => "PRIORIDAD",
            "type" => "character",
            "length" => 1,
            "precision" => 0,
        ],
        [
            "name" => "FORM_ING",
            "type" => "character",
            "length" => 1,
            "precision" => 0,
        ]
    ];
    
}

