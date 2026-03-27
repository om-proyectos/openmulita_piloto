<?php 

include("configuracion/globales.php");

@$paramtro  = $_POST['parametro'];


if($paramtro == 'listaGestiones'){
	require_once ("modulos/sistema/PHP/ajax/select_modulosGestion.php");
}

if($paramtro == 'listaPermisos'){
	require_once ("modulos/sistema/PHP/ajax/select_gestionPermisos.php");
}



// cargarAjax

?>















