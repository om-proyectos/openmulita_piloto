<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_permisos_modelo.php");

	$filtros = array('idCategoria' => $IDFICHA);
	$objUsuACat			= new sistema_usuariosAsociacionCategorias_modelo();
	$listarUsuACat 		= $objUsuACat->listar($filtros);
	
?>

<div class='x_panel'>
	<div class='x_title'>
		<h2>
			<i class='fa fa-align-left'></i> <?=$xmlFormulario->titulos->usuarios?>  <small></small>
		</h2>
		<ul class='nav navbar-right panel_toolbox'>
			<li>
				<button  class='btn btn-round btn-primary' onclick='modalIngresarAsociacionUsuario()'>
					<i class='fa fa-edit m-right-xs'></i>
					<?=$xmlFormulario->botones->ingresar?>
				</button>
			</li>
		</ul>
		<div class='clearfix'></div>
	</div>
	<div class='x_content'>

		<div class='card-box table-responsive'>
			<table id='datatable2'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
				<thead>
					<tr>
						<th><?=$xmlFormulario->campos->idRegistro?></th>
						<th><?=$xmlFormulario->campos->categorias?></th>
						<th><?=$xmlFormulario->campos->usuarios?></th>
						<th><?=$xmlFormulario->campos->estado?></th>				
						<th><?=$xmlFormulario->campos->acciones?></th>
					</tr>
				</thead>								
				<tbody>
<?php 								
				foreach ($listarUsuACat['registros'] as $resultado){											
				
					$idRegistro = $resultado['idRegistro'];												

?>
					<tr>
						<td scope='row'><?=$idRegistro?></td>
						<td><?=$resultado['nombreCategoria']?></td>
						<td><?=$resultado['nombreUsuario']?></td>
						<td><?=$resultado['estado']?></td>						
						<td>		
							<button  class='btn btn-success btn-xs' onclick='modalValidadorClave("asociacionCategoriaActivar",<?=$idRegistro?>,"<?=$xmlFormulario->modals->activarCategoria?>")'>
								<i class='fa fa-arrow-up m-right-xs'></i><?=$xmlFormulario->botones->activar?>
							</button>
							<button  class='btn btn-warning btn-xs' onclick='modalValidadorClave("asociacionCategoriaDesactivar",<?=$idRegistro?>,"<?=$xmlFormulario->modals->desactivarCategoria?>")'>
								<i class='fa fa-arrow-down m-right-xs'></i><?=$xmlFormulario->botones->desactivar?>
							</button>
						</td>
					</tr>
<?php 
					}
?>									
				</tbody>
			</table>
		</div>
	</div>
</div>

<div id='modalIngresarAsociacionUsuario' class='modal fade' role='dialog'>
	<div class='modal-dialog'>
		<!-- Modal content-->
		<div class='modal-content'>
			<div class='modal-header'>
				<button type='button' class='close' data-dismiss='modal'>&times;</button>
				<h4 class='modal-title'><?=$xmlFormulario->modals->agregarUsuario?></h4>
			</div>
			<div class='modal-body'>
				<br />
				<form method='POST' class='form-horizontal' data-parsley-validate >
					<div class='form-group'>
						<label class='control-label col-md-3'>
							<?=$xmlFormulario->campos->usuarios?>: <span class='required'>*</span>
						</label>
						<select 
							class='select2_single form-control' 
							style='width:200px' 
							tabindex='-1' 
							name='idUsuario'
							data-parsley-required='true'
						 	data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'>
							<option></option>
<?php 
							foreach ($objUsuario->listaSelect() AS $lista){
?>			
							<option value='<?=$lista['idRegistro']?>'><?=$lista['nombre']?></option>
<?php 
							}
?>								
															
						</select>
					</div>
					<div class='form-group'></div>
					<div class='form-group' >
						<label class='control-label col-md-3 col-sm-3 col-xs-12'></label>
						<input type='hidden' name='integracion' value='<?=$INTEGRACION?>'>	
						<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
						<input type='hidden' name='gestion' value='<?=$GESTION?>'>
						<input type='hidden' name='accion' value='asociacionCategoriaIngresar'>
						<input type='hidden' name='formulario' value='<?=$FORMULARIO?>'>
						<input type='hidden' name='idCategoria' value='<?=$IDFICHA?>'>
						<input type='hidden' name='idFicha' value='<?=$IDFICHA?>'>		
						<input type='hidden' name='codigoTransaccion' value='<?=$CODIGOTRANSACCION?>'>														
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button type='submit' class='btn btn-primary'><?=$xmlFormulario->botones->ingresar?></button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>	
	