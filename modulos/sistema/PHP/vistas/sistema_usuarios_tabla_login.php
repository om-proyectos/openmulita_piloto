<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	
	$objUsuario = new sistema_usuarios_modelo();
	$xmlTabla = $objUsuario->cargarIdioma("sistema",$IDIOMA);
	
	$objUsuario->cargarUsuarioSistema($SISUSER);

	$listaTabla = $objUsuario->listasLogin();
		
	$campACCIONES = TRUE;
	$campFICHA = TRUE;
	$botonINGRESAR = TRUE;
	$modalCLAVE = TRUE;
	
	$FICHA = "";
	$ACTIVAR = "";
	$DESACTIVAR = "";
	$INGRESAR = "";
	$CANTIDADCAMPOS = "5";
	
	$listaHoras = array();
	$listaMinutos = array();
	
	for($i=1; $i<=24; $i++  ){
		$casteo = $i;
		if($casteo < 10){
			$casteo = "0".$i;
		}
		$listaHoras[] = $casteo;
	}
	for($i=1; $i<=59; $i++  ){
		$casteo = $i;
		if($casteo < 10){
			$casteo = "0".$i;
		}
		$listaMinutos[] = $casteo;
	}
	
	$arrayTipoLogin = array('Entrada','Salida','Descanso','Retorno','Error');

	//include ("web/templatePHP/sistema/sistema_usuarios_tabla_login_template.php");
	
?>
	