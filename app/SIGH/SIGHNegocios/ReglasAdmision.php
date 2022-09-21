<?php

namespace App\SIGH\SIGHNegocios;

use App\SIGH\SIGHCommon\DOPaciente;

class ReglasAdmision {

    public static function PacienteCrearNroAutogenerado(DOPaciente $oPaciente)
    {
        $P1 = "";    //Primer digito del apellido paterno
        $P4 = "";    //Cuarto Digito del apellido paterno
        $M1 = "";    //Primer digito del apellido materno
        $M4 = "";    //Cuarto digito del apellido materno
        $N11 = "";   //Primer digito del primer nombre
        $N41 = "";   //Cuarto digito del primer materno
        $N12 = "";   //Primer digito del Ultimo materno
        $N42 = "";   //Cuarto digito del Ultimo materno
        $D = "";     //Digito de verificacion
        $DD = "";
        $MM = "";
        $AAA = "";
        $sTemp = "";

        $DD = Left($oPaciente->FechaNacimiento, 2);
        $MM = Mid($oPaciente->FechaNacimiento, 4, 2);
        $AAA = Mid($oPaciente->FechaNacimiento, 8, 3);

        self::DevuelvePrimeryCuartoCaracter( $oPaciente->ApellidoPaterno, $P1, $P4); // DIAZ
        self::DevuelvePrimeryCuartoCaracter( $oPaciente->ApellidoMaterno, $M1, $M4); // RAMOS
        self::DevuelvePrimeryCuartoCaracter( $oPaciente->PrimerNombre, $N11, $N41);  // ROMEL
        self::DevuelvePrimeryCuartoCaracter( $oPaciente->segundoNombre, $N12, $N42); // HAMMERLIN

        // dd([
        //     'P1' => $P1,
        //     'P4' => $P4,
        //     'M1' => $M1,
        //     'M4' => $M4,
        //     'N11' => $N11,
        //     'N41' => $N41,
        //     'N12' => $N12,
        //     'N42' => $N42,
        // ]);

        $sTemp = $AAA . $MM . $DD . $oPaciente->IdTipoSexo . $P1 . $P4 . $M1 . $M4 . $N11 . $N41 . $N12 . $N42;
        return $sTemp . self::Modulo10($sTemp) . Format($oPaciente->FechaNacimiento, 'H:i');
    }

    public static function Modulo10($sValor)
    {
        $sTemp = 0;
        $I = 0;
        $k = 0;
        $iTotal = 0;
        $sTemp = "";
            
        for ($I=0; $I < Len($sValor); $I++) {
            if(IsNumeric(Mid($sValor, $I, 1)) ) {
                $sTemp = $sTemp + Mid($sValor, $I, 1);
            } else {
                $sTemp = $sTemp . self::DevuelveValorEnNumeros(Mid($sValor, $I, 1));
            }
        }
        // Acumula total de digitos
        $iTotal = 0;

        for ($I=1; $I < Len($sTemp) ; $I++) { 
            if( $I % 2 != 0) {
                $k = CInt(Mid($sTemp, $I, 1)) * 2;
                $iTotal = $iTotal + ($k - ($k % 10)) / 10 + ($k % 10);
            } else {
                $iTotal = $iTotal + CInt(Mid($sTemp, $I, 1));
            }
        }
    
        if (($iTotal % 10) == 0) {
            $Modulo10 = 0;
        } else {
            $Modulo10 = 10 - ($iTotal % 10);
        }

        return $Modulo10;
    }

    public static function DevuelveValorEnNumeros($sCaracter)
    {
        switch (true) {
            case in_array($sCaracter, range('A', 'N')):
                return Asc($sCaracter) - 55;
                break;
            case $sCaracter=='Ñ':
                return 24;
                break;
            case in_array($sCaracter, range('O', 'Z')):
                return Asc($sCaracter) - 54;
                break;
        }
    }

    public static function DevuelvePrimeryCuartoCaracter($sPalabra, &$C1, &$C2)
    {
        $sTemp = "";
        if( $sPalabra ) {
            $sTemp = self::ObtenerUltimaPalabra(self::EliminarConjunciones($sPalabra));
            $C1 = UCase(Left($sTemp, 1));
            $C2 = UCase(self::DevuelveCuartoCaracter($sTemp));
        } else {
            $C1 = "X";
            $C2 = "X";
        }
    }

    public static function DevuelveCuartoCaracter($sPalabra)
    {
        if (Len($sPalabra) <= 4) {
            return Right($sPalabra, 1);
        } else {
            return Mid($sPalabra, 4, 1);
        }
    }

    public static function ObtenerUltimaPalabra($sTexto)
    {
        $sTexto = trim($sTexto);
        $lastSpace = strrpos($sTexto, " ");
        if($lastSpace===false) {
            return $sTexto;
        }else {
            return substr($sTexto, $lastSpace+1);
        }
    }

    public static function EliminarConjunciones($sPalabra)
    {
        $sTemp = "";
        $sTemp = str_replace(" DE ", " ", $sPalabra);
        $sTemp = str_replace(" DEL ", " ", $sTemp);
        $sTemp = str_replace(" EL ", " ", $sTemp);
        $sTemp = str_replace(" LA ", " ", $sTemp);
        $sTemp = str_replace(" LOS ", " ", $sTemp);
        $sTemp = str_replace(" LAS ", " ", $sTemp);

        return $sTemp;
    }
}