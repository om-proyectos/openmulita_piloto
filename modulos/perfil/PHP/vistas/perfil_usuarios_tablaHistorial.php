<?php 

	$PERFILVISTA = "OK";
	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	
	$objUsuarioTabla = new sistema_usuarios_modelo();
	$xmlTabla = $objUsuarioTabla->tablasIdioma($MODULO,$GESTION,"usuariosListarHistorial",$IDIOMA);
	
	$objUsuarioTabla->cargarUsuarioSistema($SISUSER);

	$filtros = array("idUsuario"=>$SISUSER);
	$listarTabla = $objUsuarioTabla->listarHistorial($filtros);
	

?>
	
<div class='card-box table-responsive'>
	<table id='datatable'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
		<thead>
			<tr>
				<th><?=$xmlTabla->columnas->idRegistro?></th>
				<th><?=$xmlTabla->columnas->tipoEdicion?></th>
				<th><?=$xmlTabla->columnas->fecha?></th>
				<th><?=$xmlTabla->columnas->usuario?></th>				
				<th><?=$xmlTabla->columnas->valores?></th>
			</tr>
		</thead>								
		<tbody>
<?php 								
		foreach ($listarTabla['registros'] as $resultado){
			$idRegistro = $resultado['idRegistro'];
			
?>
			<tr>
				<td scope='row'><?=$idRegistro?></td>
				<td><?=$resultado['tipoEdicion']?></td>
				<td><?=$resultado['fecha']?></td>
				<td><?=$resultado['usuarioEdito']?></td>		
				<td><?=$resultado['valor']?></td>	
			</tr>
<?php 
		}
?>									
		</tbody>
	</table>
</div>