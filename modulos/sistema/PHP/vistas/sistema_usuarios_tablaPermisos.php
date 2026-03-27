<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_permisos_modelo.php");

	$objPermisos = new sistema_permisos_modelo();
	
	$objPermisos->cargarUsuarioSistema($SISUSER);
	$filtros = array("idUsuario"=>$IDFICHA);
	$listarTabla = $objPermisos->listar($filtros);
		
	
?>


<div class='x_panel'>
	<div class='x_title'>
		<h2>
			<i class='fa fa-align-left'></i><?=$xmlFormulario->titulos->permisos?> <small></small>
		</h2>
		<ul class='nav navbar-right panel_toolbox'>
			<li>
				<button  class='btn btn-round btn-primary' onclick='modalIngresarPermiso()'>
					<i class='fa fa-edit m-right-xs'></i>
					<?=$xmlFormulario->botones->ingresar?>
				</button>
			</li>
		</ul>
		<div class='clearfix'></div>
	</div>
	<div class='x_content'>
		<div class='card-box table-responsive'>
			<table id='datatable3'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
				<thead>
					<tr>
						<th><?=$xmlTabla->campos->idRegistro?></th>
						<th><?=$xmlTabla->campos->modulos?></th>
						<th><?=$xmlTabla->campos->gestiones?></th>
						<th><?=$xmlTabla->campos->acciones?></th>
						<th><?=$xmlTabla->campos->estado?></th>
						<th><?=$xmlTabla->campos->ficha?></th>
						<th><?=$xmlTabla->campos->acciones?></th>
					</tr>
				</thead>								
				<tbody>
<?php 								
		foreach ($listarTabla['registros'] as $resultado){
		
		
			$idRegistro = $resultado['idRegistro'];
						
			switch ($resultado['idEstado']){
				case 1:
				case 3:
					$boton = $xmlTabla->botones->activar;
					$accion = 'permisosActivar';
					$nombreA = 'fa fa-arrow-up';
					$btnColor = 'btn btn-success';
					$titulo = $xmlTabla->modals->activarPermiso;
					break;
				case 2:
				case 5:
					$boton = $xmlTabla->botones->desactivar;
					$accion = 'permisosDesactivar';
					$nombreA = 'fa fa-arrow-down';
					$btnColor = 'btn btn-warning';
					$titulo = $xmlTabla->modals->desactivarPermiso;
					break;
			}
			
?>
				<tr>
					<td scope='row'><?=$idRegistro?></td>
					<td><?=$resultado['modulo']?></td>
					<td><?=$resultado['gestion']?></td>
					<td><?=$resultado['accion']?></td>
					<td><?=$resultado['estado']?></td>				
					<td>
						<form method='POST' action='sistema.php' class='btn-group'>
							<input type='hidden' name='integracion' value='<?=$INTEGRACION?>'>	
							<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
							<input type='hidden' name='gestion' value='<?=$GESTION?>'>
							<input type='hidden' name='formulario' value='<?=$FICHA?>'>
							<input type='hidden' name='retorno' value='<?=$FORMULARIO?>'>
							<input type='hidden' name='idFicha' value='<?=$idRegistro?>'>
							<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
							<button type='submit' class='btn btn-primary btn-xs'>
								<i class='fa fa-folder'></i>
								<?=$xmlTabla->botones->ficha?>
							</button>
						</form>					
					</td>						
					<td>
<?php		
				if( $resultado['idEstado']==1 || $resultado['idEstado']==2 || $resultado['idEstado']==3 || $resultado['idEstado']==5){
?>								
							<button  class='<?=$btnColor?> btn-xs' onclick='modalValidadorClave("<?=$accion?>",<?=$idRegistro?>,"<?=$titulo?>")'>
								<i class='<?=$nombreA?> m-right-xs'></i><?=$boton?>
							</button>				
<?PHP			} ?>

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


<div id='modalIngresarPermiso' class='modal fade' role='dialog'>
	<div class='modal-dialog'>
		<!-- Modal content-->
		<div class='modal-content'>
			<div class='modal-header'>
				<button type='button' class='close' data-dismiss='modal'>&times;</button>
				<h4 class='modal-title' ><?=$xmlFormulario->modals->ingresarPermiso?></h4>
			</div>
			<div class='modal-body'>
				<br />
				<form method='POST' class='form-horizontal' action='<?=$FORMULARIOPRINCIPAL?>' data-parsley-validate >
					<div class='form-group'>
						<label class='control-label col-md-3 col-sm-3 col-xs-12'>
							<?=$xmlFormulario->campos->modulo?> : <span class='required'>*</span> 
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<select 
								name='idModulo'
								id='perModulo'
								class='select2_single form-control' 
								tabindex='-1' 
								style='width:200px'
								data-parsley-required='true'
								data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'
							 	onchange='ajaxModulosGestiones(this.value)'>
								<option></option>
<?php 
								foreach ($objModulos->listaSelect() AS $lista){
?>			
								<option value='<?=$lista['idRegistro']?>'><?=$lista['nombre']?></option>
<?php 
								}
?>								
								
							</select>
						</div>
					</div>
					<div class='form-group'>
						<label class='control-label col-md-3 col-sm-3 col-xs-12'>
							<?=$xmlFormulario->campos->gestion?> : <span class='required'>*</span> 
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<select 
								name='idGestion'
								id='perGestion'
								class='select2_single form-control' 
								tabindex='-1' 
								style='width:200px'
								data-parsley-required='true'
							 	data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'
								onchange='ajaxGestionesAcciones(this.value)'>
								<option></option>								
<?php 
								foreach ($objGestiones->listaSelect(0) AS $lista){
?>			
								<option value='<?=$lista['idRegistro']?>'><?=$lista['nombre']?></option>
<?php 
								}
?>								
							</select>
						</div>
					</div>
					<div class='form-group'>
						<label class='control-label col-md-3 col-sm-3 col-xs-12'>
							<?=$xmlFormulario->campos->acciones?> : <span class='required'>*</span> 
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<select 
								name='idPermiso'
								id='perPermisos'
								class='select2_single form-control' 
								tabindex='-1' 
								style='width:200px'
								data-parsley-required='true'
							 	data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'>
								<option></option>
								<option value="todos">Todos</option>
<?php 
								foreach ($objPermiso->listaSelect(0) AS $lista){
?>			
								<option value='<?=$lista['idRegistros']?>'><?=$lista['nombre']?></option>
<?php 
								}
?>								
							</select>
						</div>
					</div>
					<div class='form-group'></div>
					<div class='form-group' >
						<label class='control-label col-md-3 col-sm-3 col-xs-12'></label>
						<input type='hidden' name='integracion' value='<?=$INTEGRACION?>'>	
						<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
						<input type='hidden' name='gestion' value='<?=$GESTION?>'>
						<input type='hidden' name='accion' value='permisosIngresar'>
						<input type='hidden' name='formulario' value='<?=$FORMULARIO?>'>
						<input type='hidden' name='idFicha' value='<?=$IDFICHA?>'>
						<input type='hidden' name='retorno' value='<?=$FORMULARIO?>'>							
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<input type='hidden' name='codigoTransaccion' value='<?=$CODIGOTRANSACCION?>'>
						<input type='hidden' name='idUsuario' value='<?=$IDFICHA?>'>
						<button type='submit' class='btn btn-primary'><?=$xmlFormulario->botones->ingresar?></button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>	