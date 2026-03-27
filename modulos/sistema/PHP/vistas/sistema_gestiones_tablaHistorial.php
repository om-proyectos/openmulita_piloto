<?php 


	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_gestiones_modelo.php");
	
	$objGestiones = new sistema_gestiones_modelo();
	$xmlTabla = $objGestiones->cargarIdioma($MODULO,$IDIOMA);
	
	$objGestiones->cargarUsuarioSistema($SISUSER);
	$listarTabla = $objGestiones->listarHistoria();
		
	
?>	



<div class='card-box table-responsive'>
	<table id='datatable2'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
		<thead>
			<tr>
				<th><?=$xmlTabla->campos->idRegistro?></th>
				<th><?=$xmlTabla->campos->nombre?></th>
				<th><?=$xmlTabla->campos->fechaEdicion?></th>
				<th><?=$xmlTabla->campos->usuarios?></th>
				<th><?=$xmlTabla->campos->valores?></th>
				<th><?=$xmlTabla->campos->estado?></th>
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
	