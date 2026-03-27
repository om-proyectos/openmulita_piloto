<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuariosAsociacionCategorias_modelo.php");


	$objUsuarioACat = new sistema_usuariosAsociacionCategorias_modelo();
	$xmlTabla 		= $objUsuarioACat->cargarIdioma($MODULO,$IDIOMA);
	
	$objUsuarioACat->cargarUsuarioSistema($SISUSER);

	$filtros	 = array('idUsuario'=>$IDFICHA);

	$listarTabla = $objUsuarioACat->listar($filtros);
	
	
?>


<div class='x_panel'>
	<div class='x_title'>
		<h2>
			<i class='fa fa-align-left'></i> <?=$xmlFormulario->titulos->categorias?>  <small></small>
		</h2>
		<ul class='nav navbar-right panel_toolbox'>
			<li>
				<button  class='btn btn-round btn-primary' onclick='modalIngresarCategoria()'>
					<i class='fa fa-edit m-right-xs'></i>
					<?=$xmlFormulario->botones->ingresar?>
				</button>
			</li>
		</ul>
		<div class='clearfix'></div>
	</div>
	<div class='card-box table-responsive'>
		<table id='datatable2'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
			<thead>
				<tr>
					<th><?=$xmlTabla->campos->idRegistro?></th>
					<th><?=$xmlTabla->campos->categorias?></th>
					<th><?=$xmlTabla->campos->usuarios?></th>
					<th><?=$xmlTabla->campos->estado?></th>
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
					$accion = 'asociacionCategoriaActivar';
					$nombreA = 'fa fa-arrow-up';
					$btnColor = 'btn btn-success';
					$titulo = $xmlTabla->modals->activarCategoria;
					break;
				case 2:
				case 5:
					$boton = $xmlTabla->botones->desactivar;
					$accion = 'asociacionCategoriaDesactivar';
					$nombreA = 'fa fa-arrow-down';
					$btnColor = 'btn btn-warning';
					$titulo = $xmlTabla->modals->desactivarCategoria;
					break;
			}
			
?>
				<tr>
					<td scope='row'><?=$idRegistro?></td>
					<td><?=$resultado['nombreCategoria']?></td>
					<td><?=$resultado['nombreUsuario']?></td>
					<td><?=$resultado['estado']?></td>
					<td>
<?php		
				if( $resultado['idEstado']==1 || $resultado['idEstado']==2 || $resultado['idEstado']==3 || $resultado['idEstado']==5){
?>								
						<button  class='<?=$btnColor?> btn-xs' onclick='modalValidadorClave("<?=$accion?>",<?=$resultado['idRegistro']?>,"<?=$titulo?>")'>
							<i class='<?=$nombreA?> m-right-xs'></i><?=$boton?>
						</button>
<?php						
				}
?>
					</td>

				</tr>
<?php 
		}
?>									
			</tbody>
		</table>
	</div>
</div>		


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
				<form method='POST' class='form-horizontal' action='<?=$FORMULARIOPRINCIPAL?>' data-parsley-validate >
					<div class='form-group'>
						<label class='control-label col-md-3'>
							<?=$xmlFormulario->campos->categorias?> <span class='required'>*</span>
						</label>
						<select 
							class='select2_single form-control' 
							style='width:200px' 
							tabindex='-1' 
							name='idCategoria'
							data-parsley-required='true'
						 	data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'>
							<option></option>
<?php 
							foreach ($objUsaCategoria->listaSelect() AS $lista){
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
						<input type='hidden' name='retorno' value='<?=$FORMULARIO?>'>	
						<input type='hidden' name='idUsuario' value='<?=$IDFICHA?>'>
						<input type='hidden' name='idFicha' value='<?=$IDFICHA; ?>'>
						<input type='hidden' name='codigoTransaccion' value='<?=$CODIGOTRANSACCION?>'>																
						<input type='hidden' name='idioma' value='<?=$IDIOMA; ?>'>
						<button type='submit' class='btn btn-primary'><?=$xmlFormulario->botones->ingresar?></button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>	
