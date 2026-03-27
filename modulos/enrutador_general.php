<?php

include("configuracion/globales.php");

function validarPost($clavePost, $defecto = ""){
	// $claveData: es con la clave que va ir en data.
	// $clavePost: es la clave con la espero el parametro.
	// $defecto: es el valor por defecto en caso de que no venga nada.
	$retorno = isset($_POST[$clavePost])?$_POST[$clavePost]:$defecto;
	return $retorno; 	

}


$arraySistema 	= array();
$arrayData		= array();

$arrayData['id'] 				= validarPost("id","");
$arrayData['idRegistro']		= validarPost("idRegistro","");
$arrayData['idUsuario'] 		= validarPost("idUsuario","");
if($arrayData['idUsuario'] == ""){
	$arrayData['idUsuario'] 	= validarPost("selIdUsuario","");
}
$arrayData['idCategoria']		= validarPost("idCategoria","");
$arrayData['idModulo'] 			= validarPost("idModulo","");
$arrayData['idGestion'] 		= validarPost("idGestion","");
$arrayData['idPermiso'] 		= validarPost("idPermiso","");
$arrayData['idPersona']			= validarPost("selIdPersona","");
$arrayData['idMedio']			= validarPost("selIdMedio","");

$arrayData['nombre'] 			= validarPost("txtNombre","");
$arrayData['mail'] 				= validarPost("txtMail","");
$arrayData['clave'] 			= validarPost("passClave","");
$arrayData['passClaveVieja'] 	= validarPost("passClaveVieja","");
$arrayData['passClaveNueva'] 	= validarPost("passClaveNueva",""); 

$arrayData['selProvilegio'] 	= validarPost("selProvilegio","");
$arrayData['imagen'] 			= validarPost("rbutonAvatar","");
$arrayData['descripcion'] 		= validarPost("txtDescripcion","");
$arrayData['idEstado'] 			= validarPost("txtEstado","");
$arrayData['motivo'] 			= validarPost("txtMotivo","");
$arrayData['idLogin'] 			= validarPost("idLogin","");
$arrayData['horaLogin'] 		= validarPost("selHoraLogin","00").":".validarPost("selMinutoLogin","00").":00";
$arrayData['tipoLogin'] 		= validarPost("selTipo","");

if(isset($_POST["txtFechaLogin"])){
	$fechaLogin = $_POST["txtFechaLogin"];
	$date = new DateTime($fechaLogin);
	$arrayData['fechaLogin'] = $date->format('Y-m-d');
}

$codigoTransaccion = '';
if(isset($_POST["codigoTransaccion"])){
	$codigoTransaccion = $_POST["codigoTransaccion"];
}


$controlador = $MODULO."_".$GESTION."_controlador";
$rutaControladorModulo = "modulos/".$MODULO."/PHP/controladores/".$controlador.".php";

if (file_exists($rutaControladorModulo)) {

	include ("$rutaControladorModulo");
	$objControlador = new $controlador();
	$objControlador->constructor($MODULO, $GESTION, $ACCION, $FORMULARIO, $arrayData, $IDIOMA, $SISUSER, $CLAVE, $codigoTransaccion);
	$objControlador->procesar();


} else {
	$rutaControladorModulo = 'modulos/sistema/PHP/controladores/sistema_sistema_controlador.php';
	include ("$rutaControladorModulo");
	$objControlador = new sistema_sistema_controlador();
	$objControlador->constructor('sistema', "sistema", $ACCION, 'dashboardGeneral', $arrayData, $IDIOMA, $SISUSER, $CLAVE, $codigoTransaccion);
	$objControlador->procesar();
	

}


?>