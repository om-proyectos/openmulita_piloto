<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuariosCategorias_modelo.php");
	
	$objTabla = new sistema_usuariosCategorias_modelo();
	$xmlFormulario = $objTabla->cargarIdioma($MODULO,$IDIOMA);
	$listaTabla = $objTabla->listar();
		
	
?>


<script src='modulos/sistema/JS/sistema_modals_validadores.js'></script>
<script>
	function modalIngresarCategoria(){
		$("#modalIngresarCategoria").modal('show');	
	}
</script>


<div class='col-md-12 col-sm-12 col-xs-12'>
	<div class='x_panel'>
		<div class='x_title'>
			<h2>
				<?=$xmlFormulario->titulos->categorias?><small></small>
			</h2>
			<div class='nav navbar-right panel_toolbox' >
				<button class='btn btn-primary' style="color:white;" onclick="modalIngresarCategoria()">
					<?=$xmlFormulario->botones->ingresar?> 
				</button>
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
								<th><?=$xmlFormulario->campos->descripcion?></th>
								<th><?=$xmlFormulario->campos->estado?></th>
								<th><?=$xmlFormulario->campos->ficha?></th>
								<th><?=$xmlFormulario->campos->acciones?></th>
							</tr>
						</thead>
						<tbody>
<?php 	
	
	
	foreach ($listaTabla['registros'] as $resultado){

		$idRegistro = $resultado['idRegistro'];
		switch ($resultado['idEstado']){
			case 1:
			case 3:
				$boton = $xmlFormulario->botones->activar;
				$accion = 'usuariosCategoriasActivar';
				$nombreA = 'fa fa-arrow-up';
				$btnColor = 'btn btn-success';
				$titulo = $xmlFormulario->modals->activarCategoria;
				break;
			case 2:
			case 5:
				$boton = $xmlFormulario->botones->desactivar;
				$accion = 'usuariosCategoriasDesactivar';
				$nombreA = 'fa fa-arrow-down';
				$btnColor = 'btn btn-warning';
				$titulo = $xmlFormulario->modals->desactivarCategoria;
				break;
		}
		

		
?>					
							<tr>
								<td><?=$idRegistro?></td>
								<td><?=$resultado['nombreCategoria']?></td>
								<td><?=$resultado['descripcionCategoria']?></td>
								<td><?=$resultado['estado']?></td>	
								
								<td>
									<form method='POST' action='sistema.php' class='btn-group'>
										<input type='hidden' name='integracion' value='<?=$INTEGRACION?>'>	
										<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
										<input type='hidden' name='gestion' value='<?=$GESTION?>'>
										<input type='hidden' name='formulario' value='usuariosCategoriasFicha'>	
										<input type='hidden' name='idFicha' value='<?=$idRegistro?>'>	
										<input type='hidden' name='retorno' value='<?=$FORMULARIO?>'>
										<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
										<button type='submit' class='btn btn-primary btn-xs'><i class='fa fa-folder'></i><?=$xmlFormulario->botones->ficha?></button>
									</form>
								</td>								
								<td>
									<button  class='<?=$btnColor?> btn-xs' onclick='modalValidadorClave("<?=$accion?>",<?=$idRegistro?>,"<?=$titulo?>")'>
										<i class='<?=$nombreA?> m-right-xs'></i><?=$boton?>
									</button>
								</td>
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

<div id='modalIngresarCategoria' class='modal fade' role='dialog'>
	<div class='modal-dialog'>
		<!-- Modal content-->
		<div class='modal-content'>
			<div class='modal-header'>
				<button type='button' class='close' data-dismiss='modal'>&times;</button>
				<h4 class='modal-title' ><?=$xmlFormulario->modals->ingresarCategoria?></h4>
			</div>
			<div class='modal-body'>
				<br />
				<form name='formdatos' method='post' action='sistema.php' id='form-ing' class='form-horizontal form-label-left' data-parsley-validate >
					<div class='form-group'>
						<label class='control-label col-md-3 col-sm-3 col-xs-12' for='first-name'>
						<?=$xmlFormulario->campos->nombre?> : <span class='required'>*</span>
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<input
								name='txtNombre'
								id='nombre' 
								type='text' 
								class='form-control col-md-7 col-xs-12'
							 	data-parsley-pattern='[A-Za-z &#241;&#209;&#225;&#233;&#237;&#243;&#250;&#193;&#201;&#205;&#211;&#218;0-9]{2,30}'
								data-parsley-pattern-message='<?=$xmlFormulario->mensajes->nombreCategoria?>'	
								data-parsley-required='true'
								data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'
							>
						</div>
					</div>
					<div class='form-group'>
						<label class='control-label col-md-3 col-sm-3 col-xs-12' for='first-name'>
							<?=$xmlFormulario->campos->descripcion?> : <span class='required'>*</span>
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<textarea 
								name='txtDescripcion'
								id='message' 
								class='form-control' 
								data-parsley-trigger='keyup' 
								data-parsley-minlength='10' 
								data-parsley-maxlength='150' 
								data-parsley-minlength-message='<?=$xmlFormulario->mensajes->areaAlerta?>' 
								data-parsley-validation-threshold='10'
								data-parsley-required='true'
								data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'></textarea>
								<label for='message'><?=$xmlFormulario->mensajes->areaMensaje?> :</label>
							
						</div>
					</div> 
					<div class='ln_solid'></div>
					<div class='form-group'>
						<div class='col-md-6 col-sm-6 col-xs-12 col-md-offset-3'>
							<input type='hidden' name='integracion' value='<?=$INTEGRACION?>'>	
							<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
							<input type='hidden' name='gestion' value='<?=$GESTION?>'>		
							<input type='hidden' name='accion' value='usuariosCategoriasIngresar'>
							<input type='hidden' name='formulario' value='usuariosCategoriasListar'>
							<input type='hidden' name='codigoTransaccion' value='<?=$CODIGOTRANSACCION?>'>
							<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
							<button type='submit' class='btn btn-success'><?=$xmlFormulario->botones->ingresar?></button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>	