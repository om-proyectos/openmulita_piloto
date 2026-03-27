<?php


$idModulo = $_POST['idModulo'];
require_once ("modulos/sistema/PHP/modelos/sistema_gestiones_modelo.php");

$objGestiones = new sistema_gestiones_modelo();
echo("<option value=''>Ninguno</option>");

if($idModulo!=0){
	
	$listas = $objGestiones->listaSelect($idModulo);
	
	foreach ($listas AS $lista){
		echo("<option value='".$lista['idRegistro']."'>".$lista['nombre']."</option>");
	}
	
}

?>