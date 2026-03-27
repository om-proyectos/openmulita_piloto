<?PHP

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_modulos_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_gestiones_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_acciones_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuariosAsociacionCategorias_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_usuariosCategorias_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_permisos_modelo.php");

	$objDashboard = new sistema_sistema_modelo();
	$xmlFormulario = $objDashboard->cargarIdioma("sistema",$IDIOMA);
			

	$objModulos 		= new sistema_modulos_modelo();
	$objGestiones 		= new sistema_gestiones_modelo();
	$objPermiso 		= new sistema_acciones_modelo();
	$objUsuario 		= new sistema_usuarios_modelo();
	$objUsaCategoria 	= new sistema_usuariosCategorias_modelo();
	
	//$totalCitas		= $objAgenda->totalCitas();

	$totalUsuarios		= $objUsuario->totalUsuarios();
	$totalCategorias	= $objUsaCategoria->totalCategorias();
	$totalAcciones		= $objPermiso->obtenerTotalAcciones();

?>

<style>
	.verdeDegradeVertical{
		background: #01395c;
		background: linear-gradient(90deg, #01395c 40%, #004f80) ;
	}
</style>

<script src='modulos/sistema/JS/sistema_modals_validadores.js'></script>
<script>

	function modalIngresarUsuario(){
		$("#modalIngresarUsuario").modal('show');	
	}
	function modalIngresarCategorias(){
		$("#modalIngresarCategorias").modal('show');	
	}
	function modalIngresarPermisos(){
		document.getElementById('perUsuario').value = ""
		document.getElementById('perModulo').value = "";
		document.getElementById('perGestion').value = "";
		document.getElementById('perPermisos').value = "";
		$("#modalIngresarPermisos").modal('show');	
	}
	function modalIngresarPermisosCat(){
		document.getElementById('perCatCategoria').value = ""
		document.getElementById('perCatModulo').value = "";
		document.getElementById('perCatGestion').value = "";
		document.getElementById('perCatPermisos').value = "";
		$("#modalIngresarPermisosCat").modal('show');	
	}

	
	function ajaxModulosGestiones(idModulo){
		var parametros = {
				"parametro" : "listaGestiones",
				"idModulo" : idModulo
		};
		$.ajax({
				data:  parametros,
				url:   'sistema_ajax.php',
				type:  'post',
				beforeSend: function () {
						$("#perGestion").html("Procesando, espere por favor...");
				},
				success:  function (response) {
					document.getElementById("perGestion").innerHTML = response;
					document.getElementById('perPermisos').innerHTML = "";
				}
		});
	}

	function ajaxGestionesAcciones(idGestion){
		var parametros = {
			"parametro" : "listaPermisos",
			"idGestion" : idGestion
		};
		$.ajax({
				data:  parametros,
				url:   'sistema_ajax.php',
				type:  'post',
				beforeSend: function () {
						$("#perPermisos").html("Procesando, espere por favor...");
				},
				success:  function (response) {
					document.getElementById("perPermisos").innerHTML = response;
				}
		});
	}

</script>

	<div class='container'>
		<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
			<div class="tile-stats verdeDegradeVertical">
				<div class="icon"><i class="fa fa-users"></i></div>
				<div class="count"><?=$totalUsuarios?></div>
				<h3><?=$xmlFormulario->titulos->usuarios; ?></h3>
				<p></p>
			</div>
		</div>
		<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
			<div class="tile-stats verdeDegradeVertical">
				<div class="icon"><i class="fa fa-share-alt"></i></div>
				<div class="count"><?=$totalCategorias?></div>
				<h3><?=$xmlFormulario->titulos->categorias; ?></h3>
				<p></p>
			</div>
		</div>
		<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
			<div class="tile-stats verdeDegradeVertical">
				<div class="icon"><i class="fa fa-desktop"></i></div>
				<div class="count"><?=$totalAcciones?></div>
				<h3><?=$xmlFormulario->titulos->acciones; ?></h3>
				<p></p>
			</div>
		</div>
	</div>
<div class='' role='tabpanel' data-example-id='togglable-tabs'>
	<ul id='myTab' class='nav nav-tabs bar_tabs' role='tablist'>
		<li role='presentation' class='active'>
			<a href='#tab_usuarios'	id='home-tab' role='tab' data-toggle='tab' aria-expanded='true'><?=$xmlFormulario->pestanias->usuarios?></a>
		</li>
		<li role='presentation' class=''>
			<a href='#tab_categorias'	id='profile-tab' role='tab' data-toggle='tab' aria-expanded='false'><?=$xmlFormulario->pestanias->categorias; ?></a>
		</li>
		<li role='presentation' class=''>
			<a href='#tab_permisosUsuarios'	id='profile-tab' role='tab' data-toggle='tab' aria-expanded='false'><?=$xmlFormulario->pestanias->permisosUsuarios; ?></a>
		</li>
		<li role='presentation' class=''>
			<a href='#tab_permisosCategorias'	id='profile-tab' role='tab' data-toggle='tab' aria-expanded='false'><?=$xmlFormulario->pestanias->permisosCategorias; ?></a>
		</li>
	</ul>
	<div id='myTabContent' class='tab-content'>
		
		<div role='tabpanel' class='tab-pane fade active in' id='tab_usuarios' aria-labelledby='home-tab'>
			<div class="x_panel">
				<div class="x_title">
					<h2>
						<?=$xmlFormulario->titulos->usuarios?> <small></small>
					</h2>
					<div class='nav navbar-right panel_toolbox' >
						<button class='btn btn-primary' style="color:white;" onclick="modalIngresarUsuario()">
							<?=$xmlFormulario->botones->ingresar?> 
						</button>
					</div>
					<div class="clearfix"></div>
				</div>				
				<div class="x_content">
<?php 
				include ("modulos/sistema/PHP/vistas/sistema_dashboard_usuarios.php");
?>
				</div>
			</div>	
		</div>
		<div role='tabpanel' class='tab-pane fade' id='tab_categorias' aria-labelledby='home-tab'>
			<div class="x_panel">
				<div class="x_title">
					<h2>
						<?=$xmlFormulario->titulos->categorias?> <small></small>
					</h2>
					<div class='nav navbar-right panel_toolbox' >
						<button class='btn btn-primary' style="color:white;" onclick="modalIngresarCategorias()">
							<?=$xmlFormulario->botones->ingresar?> 
						</button>
					</div>
					<div class="clearfix"></div>
				</div>

<?php 
				include ("modulos/sistema/PHP/vistas/sistema_dashboard_categorias.php");	
?>
				
			</div>	
		</div>	
		<div role='tabpanel' class='tab-pane fade' id='tab_permisosUsuarios' aria-labelledby='home-tab'>
			<div class="x_panel">
				<div class="x_title">
					<h2>
						<?=$xmlFormulario->titulos->permisosUsuarios?> <small></small>
					</h2>
					<div class='nav navbar-right panel_toolbox' >
						<button class='btn btn-primary' style="color:white;" onclick="modalIngresarPermisos()">
							<?=$xmlFormulario->botones->ingresar?> 
						</button>
					</div>
					<div class="clearfix"></div>
				</div>

<?php 
				include ("modulos/sistema/PHP/vistas/sistema_dashboard_permisosUsuarios.php");
?>

			</div>	
		</div>	
				<div role='tabpanel' class='tab-pane fade' id='tab_permisosCategorias' aria-labelledby='home-tab'>
			<div class="x_panel">
				<div class="x_title">
					<h2>
						<?=$xmlFormulario->titulos->permisosCategorias?> <small></small>
					</h2>
					<div class='nav navbar-right panel_toolbox' >
						<button class='btn btn-primary' style="color:white;" onclick="modalIngresarPermisosCat()">
							<?=$xmlFormulario->botones->ingresar?> 
						</button>
					</div>
					<div class="clearfix"></div>
				</div>

<?php 
					include ("modulos/sistema/PHP/vistas/sistema_dashboard_permisosCategoria.php");
?>

			</div>	
		</div>	
	</div>
</div>



<!--*****************************************************************************************
*********************************************************************************************
******************************************************************************************-->

<?php 								
  //include ("web/templatePHP/generico/sistema_modal_validador_ficha.php");
?>

<!--*****************************************************************************************
*********************************************************************************************
******************************************************************************************-->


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
							<input type='hidden' name='formulario' value='dashboard'>
							<input type='hidden' name='retorno' value='<?=$RETORNO?>'>	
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


<!--*****************************************************************************************
*********************************************************************************************
******************************************************************************************-->


<!--*****************************************************************************************
*********************************************************************************************
******************************************************************************************-->

<div id='modalIngresarCategorias' class='modal fade' role='dialog'>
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
							<input type='hidden' name='modulo' value='sistema'>	
							<input type='hidden' name='gestion' value='usuariosCategorias'>		
							<input type='hidden' name='accion' value='usuariosCategoriasIngresar'>
							<input type='hidden' name='formulario' value='dashboard'>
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

<!--*****************************************************************************************
*********************************************************************************************
******************************************************************************************-->


<!--*****************************************************************************************
*********************************************************************************************
******************************************************************************************-->

<div id='modalIngresarPermisos' class='modal fade' role='dialog'>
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
							<?=$xmlFormulario->campos->usuarios?>: <span class='required'>*</span>
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<select 
								name='idUsuario'
								id='perUsuario'
								class='select2_single form-control' 
								style='width:200px' 
								tabindex='-1' 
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
					</div>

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
							<?=$xmlFormulario->campos->permisos?> : <span class='required'>*</span> 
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
<?php 
								foreach ($objPermiso->listaSelect(0) AS $lista){
?>			
								<option value='<?=$lista['idRegistro']?>'><?=$lista['nombre']?></option>
<?php 
								}
?>								
							</select>
						</div>
					</div>
					<div class='form-group'></div>
					<div class='form-group' >
						<label class='control-label col-md-3 col-sm-3 col-xs-12'></label>
						<input type='hidden' name='modulo' value='sistema'>	
						<input type='hidden' name='gestion' value='usuarios'>
						<input type='hidden' name='accion' value='permisosIngresar'>
						<input type='hidden' name='formulario' value='dashboard'>			
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<input type='hidden' name='codigoTransaccion' value='<?=$CODIGOTRANSACCION?>'>
						<button type='submit' class='btn btn-primary'><?=$xmlFormulario->botones->ingresar?></button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>	


<!--*****************************************************************************************
*********************************************************************************************
******************************************************************************************-->


<!--*****************************************************************************************
*********************************************************************************************
******************************************************************************************-->


<div id='modalIngresarPermisosCat' class='modal fade' role='dialog'>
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
							<?=$xmlFormulario->campos->categorias?>: <span class='required'>*</span>
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<select 
								id='perCatCategoria'
								name='idCategoria'
								class='select2_single form-control' 
								style='width:200px' 
								tabindex='-1' 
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
					</div>

					<div class='form-group'>
						<label class='control-label col-md-3 col-sm-3 col-xs-12'>
							<?=$xmlFormulario->campos->modulo?> : <span class='required'>*</span> 
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<select 
								name='idModulo'
								id='perCatModulo'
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
								id='perCatGestion'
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
							<?=$xmlFormulario->campos->permisos?> : <span class='required'>*</span> 
						</label>
						<div class='col-md-6 col-sm-6 col-xs-12'>
							<select 
								name='idPermiso'
								id='perCatPermisos'
								class='select2_single form-control' 
								tabindex='-1' 
								style='width:200px'
								data-parsley-required='true'
							 	data-parsley-required-message='<?=$xmlFormulario->mensajes->campoRequerido?>'>
								<option></option>
<?php 
								foreach ($objPermiso->listaSelect(0) AS $lista){
?>			
								<option value='<?=$lista['idRegistro']?>'><?=$lista['nombre']?></option>
<?php 
								}
?>								
							</select>
						</div>
					</div>
					<div class='form-group'></div>
					<div class='form-group' >
						<label class='control-label col-md-3 col-sm-3 col-xs-12'></label>
						<input type='hidden' name='modulo' value='sistema'>	
						<input type='hidden' name='gestion' value='usuariosCategorias'>
						<input type='hidden' name='accion' value='permisosIngresar'>
						<input type='hidden' name='formulario' value='dashboard'>			
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<input type='hidden' name='codigoTransaccion' value='<?=$CODIGOTRANSACCION?>'>
						<button type='submit' class='btn btn-primary'><?=$xmlFormulario->botones->ingresar?></button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>	


<!--*****************************************************************************************
*********************************************************************************************
******************************************************************************************-->