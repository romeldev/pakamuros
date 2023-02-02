<?php

namespace App\SIGH\Models\Common;

use Carbon\Carbon;

// EFECTIVIDAD
// "items" => 72110
// "matches" => 72017
// "fail" => 93

class Autogenerado {

    private $primerNombre;
    private $segundoNombre;
    private $apellidoPaterno;
    private $apellidoMaterno;
    private $idTipoSexo;
    private $fechaNacimiento;

    function __construct(
        string $apellidoPaterno,
        string $apellidoMaterno,
        string $primerNombre,
        string $segundoNombre,
        string $idTipoSexo=null,
        string $fechaNacimiento=null
    ){
        $this->primerNombre = $primerNombre;
        $this->segundoNombre = $segundoNombre;
        $this->apellidoPaterno = $apellidoPaterno;
        $this->apellidoMaterno = $apellidoMaterno;
        $this->idTipoSexo = $idTipoSexo;

        if($fechaNacimiento) {
            try {
                $this->fechaNacimiento =  Carbon::parse($fechaNacimiento);
            } catch (\Throwable $th) {
                throw $th;
            }
        }
    }

    public static function make(
        string $apellidoPaterno,
        string $apellidoMaterno,
        string $primerNombre,
        string $segundoNombre,
        string $idTipoSexo,
        string $fechaNacimiento
    )
    {
        $entity = new Autogenerado(
            $apellidoPaterno,
            $apellidoMaterno,
            $primerNombre,
            $segundoNombre,
            $idTipoSexo,
            $fechaNacimiento
        );
        return $entity->generate();
    }


    public static function makeSimple(
        string $apellidoPaterno,
        string $apellidoMaterno,
        string $primerNombre,
        string $segundoNombre
    )
    {
        $entity = new Autogenerado(
            $apellidoPaterno,
            $apellidoMaterno,
            $primerNombre,
            $segundoNombre,
        );
        return $entity->generateSimple();
    }

    public function generateSimple()
    {
        $P1 = "";    //Primer digito del apellido paterno
        $P4 = "";    //Cuarto Digito del apellido paterno
        $M1 = "";    //Primer digito del apellido materno
        $M4 = "";    //Cuarto digito del apellido materno
        $N11 = "";   //Primer digito del primer nombre
        $N41 = "";   //Cuarto digito del primer materno
        $N12 = "";   //Primer digito del Ultimo materno
        $N42 = "";   //Cuarto digito del Ultimo materno

        $this->get14C( $this->apellidoPaterno, $P1, $P4); // DIAZ
        $this->get14C( $this->apellidoMaterno, $M1, $M4, true); // RAMOS
        $this->get14C( $this->primerNombre, $N11, $N41);  // ROMEL
        $this->get14C( $this->segundoNombre, $N12, $N42); // HAMMERLIN

        $sTemp = $P1 . $P4 . $M1 . $M4 . $N11 . $N41 . $N12 . $N42;

        return $sTemp;
    }


    public function generate()
    {
        $P1 = "";    //Primer digito del apellido paterno
        $P4 = "";    //Cuarto Digito del apellido paterno
        $M1 = "";    //Primer digito del apellido materno
        $M4 = "";    //Cuarto digito del apellido materno
        $N11 = "";   //Primer digito del primer nombre
        $N41 = "";   //Cuarto digito del primer materno
        $N12 = "";   //Primer digito del Ultimo materno
        $N42 = "";   //Cuarto digito del Ultimo materno

        $this->get14C( $this->apellidoPaterno, $P1, $P4); // DIAZ
        $this->get14C( $this->apellidoMaterno, $M1, $M4, true); // RAMOS
        $this->get14C( $this->primerNombre, $N11, $N41);  // ROMEL
        $this->get14C( $this->segundoNombre, $N12, $N42); // HAMMERLIN

        $DD = $this->fechaNacimiento->format('d');
        $MM = $this->fechaNacimiento->format('m');
        $AAA = substr($this->fechaNacimiento->format('Y'), 1, 3);

        $sTemp = $AAA . $MM . $DD . $this->idTipoSexo . $P1 . $P4 . $M1 . $M4 . $N11 . $N41 . $N12 . $N42;

        return $sTemp . $this->mod10($sTemp) . $this->fechaNacimiento->format('H:i');
    }

    public static function DevuelvePrimeryCuartoCaracter($str, &$c1, &$c4)
    {
        $auto = new Autogenerado("", "", "", "", "", "", now()->format('Y-m-d'));

        return $auto->get14C($str, $c1, $c4);
    }

    private function get14C($str, &$c1, &$c4, $dev=false)
    {
        $str = strtoupper(trim($str));

        if(!$str) {
            $c1 = 'X';
            $c4 = 'X';
        }else{
            $str = $this->rmConjs($str);
            $parts = explode(" ", $str);
            $str = $parts[count($parts)-1];
            $c1 = $this->get1C($str);
            $c4 = $this->get4C($str, $dev);
        }

        return $c1.$c4;
    }

    private function get1C($str)
    {
        return mb_substr($str, 0, 1, "UTF-8");
    }

    private function get4C($str, $dev=false)
    {
        if(len($str) < 4){
            return mb_substr($str, len($str)-1, 1, "UTF-8");
        }else {
            return mb_substr($str, 3, 1, "UTF-8");
        }
    }

    private function rmConjs($str) {
        $sTemp = " ".$str;
        $sTemp = str_replace(" DE ", " ", $sTemp);
        $sTemp = str_replace(" DEL ", " ", $sTemp);
        $sTemp = str_replace(" EL ", " ", $sTemp);
        $sTemp = str_replace(" LA ", " ", $sTemp);
        $sTemp = str_replace(" LOS ", " ", $sTemp);
        $sTemp = str_replace(" LAS ", " ", $sTemp);
        return trim($sTemp);
    }

    public function charToNumber($char)
    {
        switch (true) {
            case in_array($char, range('A', 'N')):
                return Asc($char) - 55;
                break;
            case $char=='Ñ':
                return 24;
                break;
            case in_array($char, range('O', 'Z')):
                return Asc($char) - 54;
                break;
        }
    }

    private function mod10($str)
    {
        $digits = "";

        for ($i=0; $i < strlen($str); $i++) {
            $char = mb_substr($str, $i, 1, "UTF-8");

            if(is_numeric($char) ) {
                $digits = $digits . $char;
            } else {
                $digits = $digits . $this->charToNumber($char);
            }
        }

        // dd($digits);

        // Acumula total de digitos
        $iTotal = 0;

        for ($i=0; $i < strlen($digits) ; $i++) {
            $digit = substr($digits, $i, 1);
            if( $i % 2 == 0) {
                $k = $digit * 2;
                $iTotal = $iTotal + ($k - ($k % 10)) / 10 + ($k % 10);
            } else {
                $iTotal = $iTotal + $digit;
            }
        }

        if (($iTotal % 10) == 0) {
            $Modulo10 = 0;
        } else {
            $Modulo10 = 10 - ($iTotal % 10);
        }

        return $Modulo10;
    }
}
