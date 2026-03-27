<?php

	$PERFILVISTA = "OK";
	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_permisos_modelo.php");
		
	$objPermisos = new sistema_permisos_modelo();
	$xmlTabla = $objUsuarioTabla->tablasIdioma($MODULO,$GESTION,"usuariosListarPermisos",$IDIOMA);
	
	$objPermisos->cargarUsuarioSistema($SISUSER);
	$filtros = array("idUsuario"=>$SISUSER);
	$listarTabla = $objPermisos->listar($filtros);
	
?>

<div class='card-box table-responsive'>
	<table id='datatable3'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
		<thead>
			<tr>
				<th><?=$xmlTabla->columnas->idRegistro?></th>
				<th><?=$xmlTabla->columnas->modulos?></th>
				<th><?=$xmlTabla->columnas->gestiones?></th>
				<th><?=$xmlTabla->columnas->acciones?></th>
				<th><?=$xmlTabla->columnas->estado?></th>
			</tr>
		</thead>								
		<tbody>
<?php 								
		foreach ($listarTabla['registros'] as $resultado){
		
		
			$idRegistro = $resultado['idRegistro'];
			
?>
			<tr>
				<td scope='row'><?=$idRegistro?></td>
				<td><?=$resultado['modulo']?></td>
				<td><?=$resultado['gestion']?></td>
				<td><?=$resultado['accion']?></td>
				<td><?=$resultado['estado']?></td>				
			</tr>
<?php 
		}
?>									
		</tbody>
	</table>
</div>
	