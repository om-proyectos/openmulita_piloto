<?php 

	$PERFILVISTA = "OK";
	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuariosTransacciones_modelo.php");
	
	$objTabla = new sistema_usuariosTransacciones_modelo();
	$xmlTabla = $objTabla->tablasIdioma($MODULO,$GESTION,"usuariosTransaccionesListar",$IDIOMA);
	
	$filtros = array("idUsuario"=>$SISUSER);
	$listaTabla = $objTabla->listar($filtros);
	
?><div class='card-box table-responsive'>
	<table id='datatable4'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
		<thead>
			<tr>
				<th><?=$xmlTabla->columnas->idRegistro?></th>
				<th><?=$xmlTabla->columnas->usuario?></th>
				<th><?=$xmlTabla->columnas->modulo?></th>
				<th><?=$xmlTabla->columnas->gestion?></th>
				<th><?=$xmlTabla->columnas->accion?></th>
				<th><?=$xmlTabla->columnas->estado?></th>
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
	