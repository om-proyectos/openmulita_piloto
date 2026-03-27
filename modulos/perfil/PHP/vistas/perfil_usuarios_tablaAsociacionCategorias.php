<?php 

	$PERFILVISTA = "OK";
	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuariosAsociacionCategorias_modelo.php");


	$objUsuarioACat = new sistema_usuariosAsociacionCategorias_modelo();
	$xmlTabla 		= $objUsuarioACat->tablasIdioma($MODULO,$GESTION,"usuariosListarAsociacionCategorias",$IDIOMA);
	
	$objUsuarioACat->cargarUsuarioSistema($SISUSER);
	$filtros	 = array('idUsuario'=>$IDFICHA);
	$listarTabla = $objUsuarioACat->listar($filtros);

	
?>

<div class='card-box table-responsive'>
	<table id='datatable2'  class='table table-striped table-bordered' style='width: 100%'>
		<thead>
			<tr>
				<th><?=$xmlTabla->columnas->idRegistro?></th>
				<th><?=$xmlTabla->columnas->categoria?></th>
				<th><?=$xmlTabla->columnas->usuario?></th>
				<th><?=$xmlTabla->columnas->estado?></th>
			</tr>
		</thead>								
		<tbody>
<?php 								
		foreach ($listarTabla['registros'] as $resultado){
			
?>
			<tr>
				<td scope='row'><?=$idRegistro?></td>
				<td><?=$resultado['nombreCategoria']?></td>
				<td><?=$resultado['nombreUsuario']?></td>
				<td><?=$resultado['estado']?></td>

			</tr>
<?php 
		}
?>									
		</tbody>
	</table>
</div>
	

	