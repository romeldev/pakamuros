<?php

namespace App\Services;

class Parametros
{
	public static function SeleccionaFilaParametro($idParametro)
	{
		$data = Procedure::ParametrosSeleccionarPorId($idParametro);
		if( count($data) > 0 ) {
			$row = $data[0];
			$value = $row->ValorTexto;
			if( in_array($value, ['s', 'n']) ) {
				return strtoupper($value);
			}else {
				return $value;
			}
		}
		return null;
	}
}
