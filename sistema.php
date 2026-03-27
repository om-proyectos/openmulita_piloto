
<?php 

include("configuracion/globales.php");


if(isset($SISUSER)){
		
	$interfaz = "web/interface.php";
	include("$interfaz");
	
}else{
	
	include('index.php');
	
}




?>
