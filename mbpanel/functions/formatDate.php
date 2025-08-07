<?php
function formatDateMySql($fecha,$separador)
{
	//Año-Mes-Dia Hora:Minuto:Segundo
	$f=explode($separador,$fecha);
	$dia=$f[0];
	$mes=$f[1];
	$anio=$f[2];
	$fechaNueva=$anio."-".$mes."-".$dia;
	return $fechaNueva;
}

function formatDateUser($fecha,$separador)
{
	//Año-Mes-Dia Hora:Minuto:Segundo
	$f=explode($separador,$fecha);
	$dia=$f[2];
	$mes=$f[1];
	$anio=$f[0];
	$fecha=$dia."/".$mes."/".$anio;
	return $fecha;
}
?>