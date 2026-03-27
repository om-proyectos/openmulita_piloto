<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	
	$objUsuario = new sistema_usuarios_modelo();
	$xmlFormulario = $objUsuario->cargarIdioma($MODULO,$IDIOMA);
	

	
	$buscar = (isset($_POST['buscar']))?$_POST['buscar']:"";
	$pagina = isset($_POST['pagina'])?$_POST['pagina']:1;
	$pagina = ($pagina<1)?1:$pagina;	

	$filtros = array("limite" => 50, "buscar"=>$buscar);
	$listaTotal = $objUsuario->totalLista($filtros)+1;
	$totalPagina = floor($listaTotal/$filtros["limite"]);

	$filtros['pagina'] = ($totalPagina <= $pagina)?$totalPagina:$pagina;
	$listaTabla = $objUsuario->listar($filtros);

	$filtrosUno = array("estado"=>2);
	$totalActivo = $objUsuario->totalLista($filtrosUno);
	$filtrosDos = array("estado"=>3);
	$totalDesactivado = $objUsuario->totalLista($filtrosDos);
	$filtrosTres = array("noEstadoIn"=>"'2','3'");
	$totalOtros = $objUsuario->totalLista($filtrosTres);

?>


<script src='modulos/sistema/JS/sistema_modals_validadores.js'></script>
<script>
	var arrayCheck = new Array();

	function modalIngresarUsuario(){
		$("#modalIngresarUsuario").modal('show');	
	}

	function testCheck(){
		console.log("CAsa");	
	}

	function modalCambioEstadoVarios(accion,titulo){	
		var checbox = document.querySelectorAll("#artCheck");
		for(i=0; i<checbox.length; i++){
			//console.log("contando"+i);
			if (checbox[i].checked==true){
				var input = document.createElement("input");
				input.setAttribute("type", "hidden");
				input.setAttribute("name",  checbox[i].value);
				input.setAttribute("value", checbox[i].value);
				document.getElementById("hidVarios").appendChild(input);						      
			}
		}
		document.getElementById("valAccionVarios").value = accion;				
		document.getElementById('valVaTitulo').innerHTML = titulo;
		$("#modalCambioEstadoVarios").modal('show');
	}


</script>


<div class='col-md-12 col-sm-12 col-xs-12'>
	<div class='x_panel'>
		<div class='x_title'>
			<h2>
				<?=$xmlFormulario->titulos->usuarios?><small></small>
			</h2>			
			<div class='nav navbar-right panel_toolbox' >
				<button class='btn btn-warning' style="color:white;" onclick="modalCambioEstadoVarios('usuariosDesactivarVarios','<?=$xmlFormulario->modals->desactivarUsuario?>')">
					<?=$xmlFormulario->botones->desactivarVarios?> 
				</button>
			</div>
			<div class='nav navbar-right panel_toolbox' >
				<button class='btn btn-primary' style="color:white;" onclick="modalCambioEstadoVarios('usuariosActivarVarios','<?=$xmlFormulario->modals->activarUsuario?>')">
					<?=$xmlFormulario->botones->activarVarios?> 
				</button>
			</div>
			<div class='nav navbar-right panel_toolbox' >
				<button class='btn btn-primary' style="color:white;" onclick="modalIngresarUsuario()">
					<?=$xmlFormulario->botones->ingresar?> 
				</button>
			</div>
			<div class='clearfix'></div>
		</div>
		<div class='x_content'>
			<div class="row">
 				<div class="col-md-12">		
					<div class="row">
						<div class="animated flipInY col-lg-3 col-md-3 col-sm-6  ">
							<div class="tile-stats">
								<div class="icon" >
									<i class="fa fa-users" style="color:#337ab7"></i>
								</div>
								<div class="count"><?=$listaTotal-1?></div>
								<h3>Total Usuarios</h3>
								<p>El numero total de usuario.</p>
							</div>
						</div>					
						<div class="animated flipInY col-lg-3 col-md-3 col-sm-6  ">
							<div class="tile-stats">
								<div class="icon">
									<i class="fa fa-sort-amount-desc"  style="color:#337ab7"></i>
								</div>
								<div class="count"><?=$totalActivo?></div>
								<h3>Total Activos</h3>
								<p>Total usuarios activados.</p>
							</div>
						</div>
						<div class="animated flipInY col-lg-3 col-md-3 col-sm-6  ">
							<div class="tile-stats">
								<div class="icon">
									<i class="fa fa-check-square-o"  style="color:#337ab7"></i>
								</div>
								<div class="count"><?=$totalDesactivado?></div>
								<h3>Total Desactivados</h3>
								<p>Total usuarios desactivados.</p>
							</div>
						</div>
						<div class="animated flipInY col-lg-3 col-md-3 col-sm-6  ">
							<div class="tile-stats">
								<div class="icon">
									<i class="fa fa-comments-o" style="color:#337ab7"></i>
								</div>
								<div class="count"><?=$totalOtros?></div>
								<h3>Otros</h3>
								<p>Usuarios con otros estados.</p>
							</div>
						</div>
					</div>
				</div>
			</div>			
			<div class='row'>
				<div class="title_right col-md-12 col-sm-12 col-xs-12">
					<div class="col-md-5 col-sm-5   form-group row pull-right top_search">
						<form method='POST' action='sistema.php'>
							<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
							<input type='hidden' name='gestion' value='<?=$GESTION?>'>
							<input type='hidden' name='formulario' value='usuariosListar'>		
							<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
							<div class="input-group">
								<input type="text" class="form-control" name="buscar" placeholder="Buscar">
								<span class="input-group-btn">
									<button class="btn btn-primary" type='submit'>
										<i class='fa fa-search' style="color:white;"></i>
									</button>
								</span>
							</div>							
						</form>		
					</div>
				</div>
				<div class='card-box col-md-12 col-sm-12 col-xs-12'>
					<table class="table table-striped jambo_table bulk_action">
						<thead>
							<tr class="headings">
								<th>
									<input type="checkbox" id="check-all" class="flat" onclick="testCheck()">
								</th>
								<th class="column-title"><?=$xmlFormulario->campos->idRegistro?></th>
								<th class="column-title"><?=$xmlFormulario->campos->nombre?></th>
								<th class="column-title"><?=$xmlFormulario->campos->mail?></th>
								<th class="column-title"><?=$xmlFormulario->campos->descripcion?></th>
								<th class="column-title"><?=$xmlFormulario->campos->estado?></th>								
								<th class="column-title"><?=$xmlFormulario->campos->ficha?></th>
								<th class="column-title"><?=$xmlFormulario->campos->acciones?></th>									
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
				$accion = 'usuariosActivar';
				$nombreA = 'fa fa-arrow-up';
				$btnColor = 'btn btn-success';
				$titulo = $xmlFormulario->modals->activarUsuario;
				break;
			case 2:
			case 5:
				$boton = $xmlFormulario->botones->desactivar;
				$accion = 'usuariosDesactivar';
				$nombreA = 'fa fa-arrow-down';
				$btnColor = 'btn btn-warning';
				$titulo = $xmlFormulario->modals->desactivarUsuario;
				break;
		}
		

		
?>					
								<tr>
									<td scope='row'>
										<input type="checkbox" id="artCheck" name="usu_<?=$idRegistro?>" value="usu_<?=$idRegistro?>">	
									</td>
									<td><?=$resultado['idRegistro']?></td>
									<td><?=$resultado['nombre']?></td>
									<td><?=$resultado['mail']?></td>
									<td><?=$resultado['descripcion']?></td>
									<td><?=$resultado['estado']?></td>				
									<td>
										<form method='POST' action='sistema.php' class='btn-group'>
											<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
											<input type='hidden' name='gestion' value='<?=$GESTION?>'>
											<input type='hidden' name='formulario' value='usuarioFicha'>	
											<input type='hidden' name='idFicha' value='<?=$resultado['idRegistro']?>'>	
											<input type='hidden' name='retorno' value='<?=$FORMULARIO?>'>
											<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
											<button type='submit' class='btn btn-primary btn-xs'><i class='fa fa-folder'></i><?=$xmlFormulario->botones->ficha?></button>
										</form>
									</td>
									<td><?php		
							if( $resultado['idEstado']==1 || $resultado['idEstado']==2 || $resultado['idEstado']==3 || $resultado['idEstado']==5){						
?>									
									<button  class='<?=$btnColor?> btn-xs' onclick='modalValidadorClave("<?=$accion?>",<?=$resultado['idRegistro']?>,"<?=$titulo?>")'>
										<i class='<?=$nombreA?> m-right-xs'></i><?=$boton?>
									</button>
<?PHP
							}
?>

									</td>
							</tr>	
<?php 				}	?>	
							<tr>
								<td class="headings" colspan="10">
									<div class="row" style="margin-right:2px">
										<div class="btn-toolbar navbar-right" role="toolbar" aria-label="Toolbar with button groups">	
											<form method='POST' action='sistema.php' class='btn-group'>
												<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
												<input type='hidden' name='gestion' value='<?=$GESTION?>'>
												<input type='hidden' name='formulario' value='usuariosListar'>	
												<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
												<input type='hidden' name='pagina' value='1'>	
												<input type='hidden' name='buscar' value='<?=$buscar?>'>	
												<button type='submit' class="btn btn-secondary"><<</button>
											</form>
											<form method='POST' action='sistema.php' class='btn-group'>
												<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
												<input type='hidden' name='gestion' value='<?=$GESTION?>'>
												<input type='hidden' name='formulario' value='usuariosListar'>	
												<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
												<input type='hidden' name='pagina' value='<?=$filtros['pagina']-1?>'>	
												<input type='hidden' name='buscar' value='<?=$buscar?>'>	
												<button type='submit' class="btn btn-secondary"><</button>
											</form>
<?php
								for($i = 1 ; $totalPagina >= $i; $i++ ){
											$botonClass = "secondary";
											if($i == $filtros['pagina']){
												$botonClass = "primary";
											}
?>											
											<form method='POST' action='sistema.php' class='btn-group'>
												<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
												<input type='hidden' name='gestion' value='<?=$GESTION?>'>
												<input type='hidden' name='formulario' value='usuariosListar'>	
												<input type='hidden' name='retorno' value='<?=$FORMULARIO?>'>
												<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
												<input type='hidden' name='pagina' value='<?=$i?>'>	
												<input type='hidden' name='buscar' value='<?=$buscar?>'>	
												<button type='submit' class="btn btn-<?=$botonClass?>"><?=$i?></button>
											</form>
<?php
								}
?>

											<form method='POST' action='sistema.php' class='btn-group'>
												<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
												<input type='hidden' name='gestion' value='<?=$GESTION?>'>
												<input type='hidden' name='formulario' value='usuariosListar'>	
												<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
												<input type='hidden' name='pagina' value='<?=$filtros['pagina']+1?>'>	
												<input type='hidden' name='buscar' value='<?=$buscar?>'>	
												<button type='submit' class="btn btn-secondary">></button>
											</form>
											<form method='POST' action='sistema.php' class='btn-group'>
												<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
												<input type='hidden' name='gestion' value='<?=$GESTION?>'>
												<input type='hidden' name='formulario' value='usuariosListar'>	
												<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
												<input type='hidden' name='pagina' value='<?=$totalPagina?>'>	
												<input type='hidden' name='buscar' value='<?=$buscar?>'>	
												<button type='submit' class="btn btn-secondary">>></button>
											</form>
										</div>
									</div>
								</td>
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


<div id='modalIngresarUsuario' class='modal fade' role='dialog'>
	<div class='modal-dialog'>
		<!-- Modal content-->
		<div class='modal-content'>
			<div class='modal-header'>
				<button type='button' class='close' data-dismiss='modal'>&times;</button>
				<h4 class='modal-title' ><?=$xmlFormulario->modals->ingresarUsuario?></h4>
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
								data-parsley-pattern='[A-Za-z]{2,30}'
								data-parsley-pattern-message='<?=$xmlFormulario->mensajes->nombreUsuario?>'	
								data-parsley-required='true'
								data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'
							>
						</div>
					</div>
					<div class='form-group'>
						<label class='control-label col-md-3 col-sm-3 col-xs-12' for='last-name'>
							<?=$xmlFormulario->campos->mail?> : <span class='required'>*</span>
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<input 
								name='txtMail' 
								id='mail' 
								type='email'
								class='form-control col-md-7 col-xs-12'
								data-parsley-required='true'
							 	data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'
							 >
							
						</div>
					</div>
					<div class='form-group'>
						<label class='control-label col-md-3 col-sm-3 col-xs-12' for='first-name'>
							<?=$xmlFormulario->campos->clave?> : <span class='required'>*</span>
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<input 
								name='passClave'
								id='passClave'
								type='password' 
								class='form-control col-md-7 col-xs-12'
								data-parsley-pattern='[A-Za-z0-9]{5,30}'
								data-parsley-pattern-message='<?=$xmlFormulario->mensajes->nombreUsuario?>'	
								data-parsley-required='true'
							 	data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'
								>
						</div>
					</div>
					<div class='form-group'>
						<label class='control-label col-md-3 col-sm-3 col-xs-12' for='first-name'>
							<?=$xmlFormulario->campos->confirmacion?> : <span class='required'>*</span>
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<input
								name='passClaveConf' 
								id='passClaveConf' 
								type='password' 
								class='form-control col-md-7 col-xs-12'
								data-parsley-equalto-message='<?=$xmlFormulario->mensajes->campoClave?>'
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
								id='txtDescripcion' 
								class='form-control' 
								data-parsley-required='true'
							 	data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'
								data-parsley-trigger='keyup' 							
								data-parsley-minlength='10' 
								data-parsley-maxlength='150' 
								data-parsley-minlength-message='<?=$xmlFormulario->mensajes->areaAlerta?>' 
								data-parsley-validation-threshold='10'></textarea>
								<label for='message'><?=$xmlFormulario->mensajes->areaMensaje?>:</label>
						</div>
					</div> 
					<div class='form-group'>
						<label class='control-label col-md-3 col-sm-3 col-xs-12'><?=$xmlFormulario->campos->imagen?> : <span class='required'>*</span></label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<label>
								<img  src='web/imagenes/avatares/avatar1.jpg' height='50' width='50'>
								<input type='radio' name='rbutonAvatar' value='avatar1' class='flat blue' checked/>
							</label>
							<label>
								<img  src='web/imagenes/avatares/avatar2.jpg' height='50' width='50'>
								<input type='radio' name='rbutonAvatar' value='avatar2' class='flat' />
							</label>
							<label>
								<img  src='web/imagenes/avatares/avatar3.jpg' height='50' width='50'>
								<input type='radio' name='rbutonAvatar' value='avatar3' class='flat'/>
							</label>
							<label>
								<img  src='web/imagenes/avatares/avatar4.jpg' height='50' width='50'>
								<input type='radio' name='rbutonAvatar' value='avatar4' class='flat'/>
							</label>
							<label>
								<img  src='web/imagenes/avatares/avatar5.jpg' height='50' width='50'>
								<input type='radio' name='rbutonAvatar' value='avatar5' class='flat'/>
							</label>
						</div>
					</div>	
					<div class='ln_solid'></div>
					<div class='form-group'>
						<div class='col-md-6 col-sm-6 col-xs-12 col-md-offset-3'>
							<input type='hidden' name='modulo' value='sistema'>	
							<input type='hidden' name='gestion' value='usuarios'>		
							<input type='hidden' name='accion' value='usuariosIngresar'>
							<input type='hidden' name='formulario' value='usuariosListar'>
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


<div id="modalCambioEstadoVarios" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title" ><span id="valVaTitulo"></span></h4>
			</div>
			<div class="modal-body">
				<br />
				<form name="CambioEstadoVarios" method="post" action="sistema.php"  id="form-ing" data-parsley-validate class="form-horizontal form-label-left">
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
								data-parsley-required="false"
								data-parsley-required-message="<?=$xmlFormulario->mensajes->campoRequerido?> " 
								data-parsley-trigger="keyup" 
								data-parsley-minlength="0" 
								data-parsley-maxlength="150" 
								data-parsley-minlength-message="<?=$xmlFormulario->mensajes->motivoAlerta?>" 
								data-parsley-validation-threshold="10"></textarea>
								<label for="message"><?=$xmlFormulario->mensajes->motivoMensaje?> :</label>
						</div>
					</div> 
					<div class="ln_solid"></div>
					<div class="form-group">
						<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3" id='hidVarios'>
							<label class="control-label col-md-3 col-sm-3 col-xs-12"></label>
							<input type="hidden" id="valAccionVarios" name="accion" value="">		
							<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
							<input type='hidden' name='gestion' value='<?=$GESTION?>'>
							<input type='hidden' name='formulario' value='usuariosListar'>
							<input type="hidden" name="codigoTransaccion" value="<?=$CODIGOTRANSACCION?>">	
							<input type="hidden" name="pagina" value="<?=$filtros['pagina']?>">																		
							<input type="hidden" name="idioma" value="<?=$IDIOMA?>">
							<button type="submit" class="btn btn-primary"><?=$xmlFormulario->botones->aceptar?></button>								
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>	

