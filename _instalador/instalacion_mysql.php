<?php

//C:\PHP5\php.exe -f "C:\xampp\htdocs\uruapps\uruerp\uruerp_desa\script_instalacion_php.php" 
// & "C:\xampp\php.exe" -f "script_instalacion_php.php"


if( file_exists('_instalador/librerias/funciones_mysql.php')){
	require_once('_instalador/librerias/funciones_mysql.php');
}else{
	require_once('librerias/funciones_mysql.php');
}
if( file_exists('_instalador/configuracion/configuracion.php')){
	require_once('_instalador/configuracion/configuracion.php');
}else{
	require_once('configuracion/configuracion.php');
}

$ruta = "_instalador/scripts/";
if( file_exists($ruta)){
}else{
	$ruta = "scripts/";
}

ini_set('max_execution_time', 500);

$horaInicio = date("Y-m-d h:i:s");


echo("*** Iniciando Instalacion ***");

$gestor = opendir($ruta);
$arrayArchivos = array();	
while (($archivo = readdir($gestor)) !== false)  {		
	$arrayArchivos[] = $archivo;
}
sort($arrayArchivos);

foreach ($arrayArchivos as $archivo){	
	
	$ruta_completa = $ruta . "/" . $archivo;
	//echo("*** Archivos ".$ruta_completa." ***  <br> \n ");
	if ($archivo != "." && $archivo != "..") {
		if (file_exists($ruta_completa)) {
			try {
				echo("\n <br>------------------------------------------------<br> \n");
				include($ruta_completa);
				echo("\n <br>------------------------------------------------<br> \n");
			} catch (Exception $e) {
				echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			}
				
		}else{
			
		}
	}
}


$horaFin = date("Y-m-d h:i:s");
$fecha1 = new DateTime($horaInicio);
$fecha2 = new DateTime($horaFin);
$diferencia = $fecha1->diff($fecha2);
printf(" \n %d horas, %d minutos, %d segundos", $diferencia->h, $diferencia->i, $diferencia->s);

?>

