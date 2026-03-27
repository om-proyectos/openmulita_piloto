<?php


$idGestion = $_POST['idGestion'];
require_once ("modulos/sistema/PHP/modelos/sistema_acciones_modelo.php");

$objAcciones = new sistema_acciones_modelo();
echo("<option value=''>Ninguno</option>");
if($idGestion!=0){
	
	$filtros = array('idGestion' => $idGestion);
	$listas = $objAcciones->listaSelect($filtros);
	echo("<option value='todos'>Todos</option>");
	foreach ($listas AS $lista){
		echo("<option value='".$lista['idRegistro']."'>".$lista['nombre']."</option>");
	}
	
}

?>