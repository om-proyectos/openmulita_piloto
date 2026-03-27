<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	
	$objTabla = new sistema_usuarios_modelo();
	$xmlTabla = $objTabla->cargarIdioma("sistema",$IDIOMA);
	
	$filtros = array("limite" => 100);
	$listaTabla = $objTabla->listar($filtros);
	
	
?>

<script>

	function modalValidadorUsuarios(accion,idRegistro,titulo){
	
		document.getElementById('idUsuTitulo').innerHTML = titulo;	
		document.getElementById('idUsuAccion').value = accion;
		document.getElementById('idUsuRegistro').value = idRegistro;
		$("#modalValidadorUsuarios").modal('show');		
		
	}

</script>

<div class='col-md-12 col-sm-12 col-xs-12'>
	<div class='x_panel'>
		<div class='x_content'>
			<div class='row'>
				<div class='card-box table-responsive'>
					<table id='datatable'  data-order='[[ 0, "desc" ]]'  class='table table-striped table-bordered' style='width: 100%'>
						<thead>
							<tr>
								<th><?=$xmlTabla->campos->idRegistro?></th>
								<th><?=$xmlTabla->campos->nombre?></th>
								<th><?=$xmlTabla->campos->descripcion?></th>
								<th><?=$xmlTabla->campos->motivo?></th>
								<th><?=$xmlTabla->campos->estado?></th>								
								<th><?=$xmlTabla->campos->ficha?></th>
								<th><?=$xmlTabla->campos->acciones?></th>	
							</tr>
						</thead>
						<tbody>
<?php 	
	
	
	foreach ($listaTabla['registros'] as $resultado){

		$idRegistro = $resultado['idRegistro'];
		switch ($resultado['idEstado']){
			case 1:
			case 3:
				$boton = $xmlTabla->botones->activar;
				$accion = 'usuariosActivar';
				$nombreA = 'fa fa-arrow-up';
				$btnColor = 'btn btn-success';
				$titulo = $xmlTabla->modals->activarUsuario;
				break;
			case 2:
			case 5:
				$boton = $xmlTabla->botones->desactivar;
				$accion = 'usuariosDesactivar';
				$nombreA = 'fa fa-arrow-down';
				$btnColor = 'btn btn-warning';
				$titulo = $xmlTabla->modals->desactivarUsuario;
				break;
		}
		

		
?>					
							<tr>
								<td><?=$resultado['idRegistro']?></td>
								<td><?=$resultado['nombre']?></td>
								<td><?=$resultado['descripcion']?></td>
								<td><?=$resultado['motivo']?></td>
								<td><?=$resultado['estado']?></td>				
								<td>
									<form method='POST' action='sistema.php' class='btn-group'>
										<input type='hidden' name='modulo' value='sistema'>	
										<input type='hidden' name='gestion' value='usuarios'>
										<input type='hidden' name='formulario' value='usuarioFicha'>	
										<input type='hidden' name='idFicha' value='<?=$idRegistro?>'>	
										<input type='hidden' name='retorno' value='<?=$FORMULARIO?>'>
										<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
										<button type='submit' class='btn btn-primary btn-xs'><i class='fa fa-folder'></i><?=$xmlTabla->botones->ficha?></button>
									</form>
								</td>
								<td>
<?php		
							if( $resultado['idEstado']==1 || $resultado['idEstado']==2 || $resultado['idEstado']==3 || $resultado['idEstado']==5){						
?>									
								<button  class='<?=$btnColor?> btn-xs' onclick='modalValidadorUsuarios("<?=$accion?>",<?=$idRegistro?>,"<?=$titulo?>")'>
									<i class='<?=$nombreA?> m-right-xs'></i><?=$boton?>
								</button>
<?PHP
							}
?>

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





<div id="modalValidadorUsuarios" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title" ><span id="idUsuTitulo"></span></h4>
			</div>
			<div class="modal-body">
				<br />
				<form name="formdatos" method="post" action="sistema.php" id="form-ing" data-parsley-validate class="form-horizontal form-label-left">
					<div class="form-group">
						<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
							<?=$xmlFormulario->campos->clave?> : <span class="required">*</span>
						</label>
						<div class="col-md-6 col-sm-6 col-xs-12">
							<input 
								name="passClave"
								type="password" 
								id="passClave"
								data-parsley-required="required" 
								data-parsley-required-message="<?=$xmlFormulario->mensajes->campoRequerido?>"
								class="form-control col-md-7 col-xs-12"
								data-validate-length="6,8">
						</div>
					</div>	
					<div class="form-group">
						<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
							<?=$xmlFormulario->campos->motivo?> : <span class="required">*</span>
						</label>
						<div class="col-md-6 col-sm-6 col-xs-12">
							<textarea 
								name="txtMotivo"
								id="message" 
								class="form-control" 
								data-parsley-required="required"
								data-parsley-required-message="<?=$xmlFormulario->mensajes->campoRequerido?> " 
								data-parsley-trigger="keyup" 
								data-parsley-minlength="10" 
								data-parsley-maxlength="150" 
								data-parsley-minlength-message="<?=$xmlFormulario->mensajes->motivoAlerta?>" 
								data-parsley-validation-threshold="10"></textarea>
								<label for="message"><?=$xmlFormulario->mensajes->motivoMensaje?> :</label>
						</div>
					</div> 
					<div class="ln_solid"></div>
					<div class="form-group">
						<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
							<label class="control-label col-md-3 col-sm-3 col-xs-12"></label>
							<input type="hidden" name="modulo" value="sistema">	
							<input type="hidden" name="gestion" value="usuarios">
							<input type="hidden" id="idUsuAccion" name="accion" value="">
							<input type="hidden" name="formulario" value="dashboard">
							<input type="hidden" id="idUsuRegistro" name="idRegistro" value="">
							<input type="hidden" name="codigoTransaccion" value="<?=$CODIGOTRANSACCION?>">																
							<input type="hidden" name="idioma" value="<?=$IDIOMA?>">
							<button type="submit" class="btn btn-primary"><?=$xmlFormulario->botones->aceptar?></button>								
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>	
