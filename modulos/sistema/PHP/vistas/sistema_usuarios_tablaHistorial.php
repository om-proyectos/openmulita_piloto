<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	
	//$SISUSER
	
	$objUsuarioTabla = new sistema_usuarios_modelo();
	
	$objUsuarioTabla->cargarUsuarioSistema($SISUSER);
	$filtros = array("idUsuario" => $IDFICHA);
	$listarTabla = $objUsuarioTabla->listarHistorial($filtros);
		
	
?>



<div class='card-box table-responsive'>
	<table id='datatable'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
		<thead>
			<tr>
				<th><?=$xmlFormulario->campos->idRegistro?></th>
				<th><?=$xmlFormulario->campos->tipoEdicion?></th>
				<th><?=$xmlFormulario->campos->fechaEdicion?></th>
				<th><?=$xmlFormulario->campos->usuarios?></th>				
				<th><?=$xmlFormulario->campos->valores?></th>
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
	