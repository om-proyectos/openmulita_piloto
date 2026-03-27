<?php
	
	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_modulos_modelo.php");
		
	$objModulo = new sistema_modulos_modelo();
	$xmlFormulario = $objModulo->cargarIdioma($MODULO,$IDIOMA);
	$objModulo->cargarModulos($IDFICHA);
	
	

	$imagenModulo = "web/imagenes/modulo_".$objModulo->obtenerParametro().".jpg";
	if(!file_exists($imagenModulo)){
		$imagenModulo = "web/imagenes/modulo_geolocalizacion.jpg";
	}
?>

<script src='modulos/sistema/JS/sistema_modals_validadores.js'></script>

<div class='row'>
	<div class='col-md-12 col-sm-12 col-xs-12'>
		<div class='x_panel'>
			<div class='x_title'>
				<h2>
					<?=$xmlFormulario->titulos->fichaModulo?>: <?=$objModulo->obtenerIDModulo()?> <small></small>
				</h2>
				<ul class='nav navbar-right panel_toolbox'>
					<li>
						<form name='formdatos' method='POST' action='sistema.php' class='btn-group'>
							<input type='hidden' name='integracion' value='<?=$INTEGRACION?>'>	
							<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
							<input type='hidden' name='gestion' value='<?=$GESTION?>'>
							<input type='hidden' name='formulario' value='modulosListar'>
							<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
							<button type='submit' class='btn btn-primary'><?=$xmlFormulario->botones->listaModulos?></button>
						</form>
					</li>
				</ul>
				<div class='clearfix'></div>
			</div>
			<div class='x_content'>
				<div class='col-md-3 col-sm-3 col-xs-12 profile_left'>
					<h3><?=$objModulo->obtenerNombreModulo()?></h3>
					<div class='profile_img'>
						<div id='crop-avatar'>
							<!-- Current avatar -->
							<img class='img-responsive avatar-view' src='<?=$imagenModulo?>' 
									alt='Avatar' 
									title='Imagen del modulo'
									width="500" height="500"/>
						</div>
					</div>		
					<ul class='list-unstyled user_data'>
						<li>
						</li>
						<li class='m-top-xs'>
						</li>
					</ul>
					<button  class='btn btn-success' onclick='modalValidadorClave("moduloActivar","<?=$IDFICHA?>","<?=$xmlFormulario->modals->activarModulo?>")'>
						<i class='fa fa-arrow-up m-right-xs'></i>
						<?=$xmlFormulario->botones->activar?>
					</button>
					<button  class='btn btn-warning' onclick='modalValidadorClave("moduloDesactivar","<?=$IDFICHA?>","<?=$xmlFormulario->modals->desactivarModulo?>")'>
						<i class='fa fa-arrow-down m-right-xs'></i>
						<?=$xmlFormulario->botones->desactivar?>
					</button>	
					<br/>
				</div>
				<div class='col-md-9 col-sm-9 col-xs-12'>
					<div class='' role='tabpanel' data-example-id='togglable-tabs'>
						<ul id='myTab' class='nav nav-tabs bar_tabs' role='tablist'>
							<li role='presentation' class='active'>
								<a href='#tab_detalle'	id='home-tab' role='tab' data-toggle='tab' aria-expanded='true'><?=$xmlFormulario->pestanias->detalles?></a>
							</li>
							<li role='presentation' class=''>
								<a href='#tab_historial'	id='profile-tab' role='tab' data-toggle='tab' aria-expanded='false'><?=$xmlFormulario->pestanias->historial?></a>
							</li>
							<li role='presentation' class=''>
								<a href='#tab_gestiones' id='profile-tab2' role='tab' data-toggle='tab' aria-expanded='false'><?=$xmlFormulario->pestanias->gestiones?></a>
							</li>
							<li role='presentation' class=''>
								<a href='#tab_acciones' id='profile-tab3' role='tab'  data-toggle='tab' aria-expanded='false'><?=$xmlFormulario->pestanias->acciones?></a>
							</li>							
						</ul>
						<div id='myTabContent' class='tab-content'>
							<div role='tabpanel' class='tab-pane fade active in' id='tab_detalle' aria-labelledby='home-tab'>
								<div class='x_panel' style='height: auto;'>
									<div class='x_title'>
										<h2>
											<?=$xmlFormulario->subMenusTitulos->datos?><small></small>
										</h2>
										<div class="nav navbar-right panel_toolbox">				
											<button  class='btn btn-success' onclick='modalValidadorClave("moduloActivar","<?=$IDFICHA?>","<?=$xmlFormulario->modals->activarModulo?>")'>
												<i class='fa fa-arrow-up m-right-xs'></i>
												<?=$xmlFormulario->botones->activar?>
											</button>
											<button  class='btn btn-warning' onclick='modalValidadorClave("moduloDesactivar","<?=$IDFICHA?>","<?=$xmlFormulario->modals->desactivarModulo?>")'>
												<i class='fa fa-arrow-down m-right-xs'></i>
												<?=$xmlFormulario->botones->desactivar?>
											</button>
										</div>
										<div class='clearfix'></div>
									</div>
									<div class='x_content' >
										<form id='form-ing' data-parsley-validate class='form-horizontal form-label-left'>
											<div class='form-group'>
												<label class='control-label col-md-3 col-sm-3 col-xs-12' for='last-name'>
													<?=$xmlFormulario->campos->nombre?> :
												</label>
												<div class='col-md-8 col-sm-6 col-xs-12'>
													<input
														class='form-control col-md-8 col-xs-12'
														value='<?=$objModulo->obtenerNombreModulo()?>'
														disabled='disabled'>
												</div>
											</div>
											<div class='form-group'>
												<label class='control-label col-md-3 col-sm-3 col-xs-12' for='first-name'>
													<?=$xmlFormulario->campos->descripcion?> :
												</label>
												<div class='col-md-8 col-sm-6 col-xs-12'>
													<textarea 
														class='form-control' 
														disabled='disabled'><?=$objModulo->obtenerDescripcion()?></textarea>
												</div>
											</div>
											<div class='clearfix'></div>
											<div class='form-group'>
												<label class='control-label col-md-3 col-sm-3 col-xs-12' for='last-name'>
													<?=$xmlFormulario->campos->estado?> :
												</label>
												<div class='col-md-8 col-sm-6 col-xs-12'>
													<input 
														class='form-control col-md-8 col-xs-12'
														value='<?=$objModulo->obtenerNombreEstado()?>'
														disabled='disabled'>
												</div>
											</div> 
											<div class='clearfix'></div>
											<div class='form-group'>
												<label class='control-label col-md-3 col-sm-3 col-xs-12' for='first-name'>
													<?=$xmlFormulario->campos->motivo?> :
												</label>
												<div class='col-md-8 col-sm-6 col-xs-12'>
													<textarea 
														class='form-control' 
														disabled='disabled'><?=$objModulo->obtenerMotivo()?></textarea>
												</div>
											</div>
										</form>
									</div>
								</div>	
							</div>
							<div role='tabpanel' class='tab-pane fade in' id='tab_historial' aria-labelledby='home-tab'>
								<div class='x_panel' style='height: auto;'>
									<div class='x_title'>
										<h2>
											<?=$xmlFormulario->subMenusTitulos->historial?><small></small>
										</h2>										
										<div class='clearfix'></div>
									</div>
<?php 													
										include ("modulos/sistema/PHP/vistas/sistema_modulos_tablaHistorial.php"); 
?>
								</div>
							</div>
							<div role='tabpanel' class='tab-pane fade' id='tab_gestiones' aria-labelledby='profile-tab'>

<?php 													
									include ("modulos/sistema/PHP/vistas/sistema_modulos_tablaGestiones.php");
									
?>

							</div>
							<div role='tabpanel' class='tab-pane fade' id='tab_acciones' aria-labelledby='profile-tab'>

<?php 													
									include ("modulos/sistema/PHP/vistas/sistema_modulos_tablaAcciones.php"); 
?>


							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class='col-md-6 col-sm-12 col-xs-12'></div>
		<div class='clearfix'></div>
	</div>
</div>

<?php 		
$GESTION = "sistema";						
include ("web/templatePHP/generico/sistema_modal_validador_ficha.php");
?>
		