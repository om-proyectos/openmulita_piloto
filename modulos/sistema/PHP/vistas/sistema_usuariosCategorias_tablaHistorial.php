<div class='x_panel' style='height: auto;'>
	<div class='x_title'>
		<h2>
			<?=$xmlFormulario->subMenusTitulos->historial?><small></small>
		</h2>										
		<div class='clearfix'></div>
	</div>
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
			foreach ($listarHistorial['registros'] as $resultado){
				$idRegistro = $resultado['idRegistro'];
								
?>
				<tr>
					<td scope='row'><?=$idRegistro?></td>
					<td><?=$resultado['tipoEdicion']?></td>
					<td><?=$resultado['fecha']?></td>
					<td><?=$resultado['usuario']?></td>
					<td><?=$resultado['valores']?></td>
				</tr>
<?php 
			}
?>									
			</tbody>
		</table>
	</div>
</div>	
	