<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuariosTransacciones_modelo.php");
	
	$objTabla = new sistema_usuariosTransacciones_modelo();
	$xmlTabla = $objTabla->cargarIdioma($MODULO,$IDIOMA);
	
	$filtros = array("idUsuario"=>$IDFICHA);
	$listaTabla = $objTabla->listar($filtros);
	
?>


<div class='card-box table-responsive'>
	<table id='datatable4'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
		<thead>
			<tr>
				<th><?=$xmlTabla->campos->idRegistro?></th>
				<th><?=$xmlTabla->campos->usuario?></th>
				<th><?=$xmlTabla->campos->modulo?></th>
				<th><?=$xmlTabla->campos->gestion?></th>
				<th><?=$xmlTabla->campos->acciones?></th>
				<th><?=$xmlTabla->campos->estado?></th>
			</tr>
		</thead>								
		<tbody>
<?php 								
		foreach ($listaTabla['registros'] as $resultado){
		
		
			$idRegistro = $resultado['idRegistro'];	
			
?>
			<tr>
				<td scope='row'><?=$idRegistro?></td>
				<td><?=$resultado['usuario']?></td>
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
	