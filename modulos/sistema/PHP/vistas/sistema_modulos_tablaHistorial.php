<?php 

	include_once("modulos/sistema/PHP/modelos/sistema_modulos_modelo.php");	
	$objModulo = new sistema_modulos_modelo();
	
	$objModulo->cargarUsuarioSistema($SISUSER);
	$listarTabla = $objModulo->listarHistoria();


?>	

<div class='x_panel' style='height: auto;'>
	<div class='x_title'>
		<h2>
			<?=$xmlFormulario->subMenusTitulos->historial?><small></small>
		</h2>										
		<div class='clearfix'></div>
	</div>
	<div class='card-box table-responsive'>
		<table id='datatable3'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
			<thead>
				<tr>
					<th><?=$xmlFormulario->campos->idRegistro?></th>
					<th><?=$xmlFormulario->campos->tipoEdicion?></th>
					<th><?=$xmlFormulario->campos->fechaEdicion?></th>
					<th><?=$xmlFormulario->campos->usuarios?></th>
					<th><?=$xmlFormulario->campos->valores?></th>
					<th><?=$xmlFormulario->campos->estado?></th>
				</tr>
			</thead>								
			<tbody>
	<?php 								
			foreach ($listarTabla['registros'] as $resultado){			
	?>
				<tr>
					<td scope='row'><?=$resultado['idRegistro']?></td>
					<td><?=$resultado['nombre'];?></td>
					<td><?=$resultado['fecha']?></td>
					<td><?=$resultado['usuario']?></td>
					<td><?=$resultado['valores']?></td>
					<td><?=$resultado['estado']?></td>			
				</tr>
	<?php 
			}
	?>									
			</tbody>
		</table>
	</div>
</div>				