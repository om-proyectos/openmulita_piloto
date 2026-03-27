<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuariosTransacciones_modelo.php");
	
	$objTabla = new sistema_usuariosTransacciones_modelo();
	$xmlFormulario = $objTabla->cargarIdioma($MODULO,$IDIOMA);
	
	$listaTabla = $objTabla->listar();

	
?>
	

<script src='modulos/sistema/JS/sistema_modals_validadores.js'></script>
<div class='col-md-12 col-sm-12 col-xs-12'>
	<div class='x_panel'>
		<div class='x_title'>
			<h2>
				<?=$xmlFormulario->titulos->listadoTransacciones?><small></small>
			</h2>
			<div class='nav navbar-right panel_toolbox' >
			</div>
			<div class='clearfix'></div>
		</div>
		<div class='x_content'>
			<div class='row'>
				<div class='card-box table-responsive'>
					<table id='datatable'  data-order='[[ 0, "desc" ]]'  class='table table-striped table-bordered' style='width: 100%'>
						<thead>
							<tr>
								<th><?=$xmlFormulario->campos->idRegistro?></th>
								<th><?=$xmlFormulario->campos->usuario?></th>
								<th><?=$xmlFormulario->campos->modulo?></th>
								<th><?=$xmlFormulario->campos->gestion?></th>
								<th><?=$xmlFormulario->campos->accioneses?></th>
								<th><?=$xmlFormulario->campos->estado?></th>
							</tr>
						</thead>
						<tbody>
<?php 	
	
	
	foreach ($listaTabla['registros'] as $resultado){		
		
?>					
							<tr>
								<td><?=$resultado['idRegistro']?></td>
								<td><?=$resultado['usuario']?></td>
								<td><?=$resultado['modulo']?></td>
								<td><?=$resultado['gestion']?></td>
								<td><?=$resultado['accion']?></td>
								<td><?=$resultado['estado']?></td>
							</tr>	
<?php 				}	?>	
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>


<?php 								
include ("web/templatePHP/generico/sistema_modal_validador_ficha.php");
?>
