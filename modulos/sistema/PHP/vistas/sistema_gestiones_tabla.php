<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_gestiones_modelo.php");
	
	$objTabla = new sistema_gestiones_modelo();
	$xmlFormulario = $objTabla->cargarIdioma($MODULO,$IDIOMA);
	
	$objTabla->cargarUsuarioSistema($SISUSER);
	$listaTabla = $objTabla->listar();
	
?>


<script src='modulos/sistema/JS/sistema_modals_validadores.js'></script>
<div class='col-md-12 col-sm-12 col-xs-12'>
	<div class='x_panel'>
		<div class='x_title'>
			<h2>
				<?=$xmlFormulario->titulos->gestiones?><small></small>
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
								<th><?=$xmlFormulario->campos->nombre?></th>
								<th><?=$xmlFormulario->campos->modulos?></th>
								<th><?=$xmlFormulario->campos->descripcion?></th>
								<th><?=$xmlFormulario->campos->estado?></th>
								<th><?=$xmlFormulario->campos->ficha?></th>
								<th><?=$xmlFormulario->campos->acciones?></th>	
							</tr>
						</thead>
						<tbody>
<?php 	
	
	
					foreach ($listaTabla['registros'] as $resultado){

						$tabIdRegistro = $resultado['idRegistro'];
						switch ($resultado['idEstado']){
							case 1:
							case 3:
								$boton = $xmlFormulario->botones->activar;
								$accion = "gestionActivar";
								$nombreA = 'fa fa-arrow-up';
								$btnColor = 'btn btn-success';
								$titulo = $xmlFormulario->modals->activarGestion;
								break;
							case 2:
							case 5:
								$boton = $xmlFormulario->botones->desactivar;
								$accion = "gestionDesactivar";
								$nombreA = 'fa fa-arrow-down';
								$btnColor = 'btn btn-warning';
								$titulo = $xmlFormulario->modals->desactivarGestion;
								break;
						}
?>					
								<tr>
									<td><?=$resultado['idRegistro']?></td>
									<td><?=$resultado['nombre']?></td>
									<td><?=$resultado['modulo']?></td>
									<td><?=$resultado['descripcion']?></td>
									<td><?=$resultado['estado']?></td>		
									
									<td>
										<form method='POST' action='sistema.php' class='btn-group'>
											<input type='hidden' name='integracion' value='<?=$INTEGRACION?>'>	
											<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
											<input type='hidden' name='gestion' value='<?=$GESTION?>'>
											<input type='hidden' name='formulario' value='gestionFicha'>	
											<input type='hidden' name='idFicha' value='<?=$tabIdRegistro?>'>	
											<input type='hidden' name='retorno' value='<?=$FORMULARIO?>'>
											<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
											<button type='submit' class='btn btn-primary btn-xs'><i class='fa fa-folder'></i><?=$xmlFormulario->botones->ficha?></button>
										</form>
									</td>									
									<td>
<?php		
							if( $resultado['idEstado']==1 || $resultado['idEstado']==2 || $resultado['idEstado']==3 || $resultado['idEstado']==5){
							
?>									
									<button  class='<?=$btnColor?> btn-xs' onclick='modalValidadorClave("<?=$accion?>",<?=$tabIdRegistro?>,"<?=$titulo?>")'>
										<i class='<?=$nombreA?> m-right-xs'></i><?=$boton?>
									</button>	
<?php						
						
							}
?>

									</td>
<?PHP					 } ?>	
							</tr>	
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
