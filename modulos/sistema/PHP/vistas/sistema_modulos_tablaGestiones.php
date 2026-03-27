<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_modulos_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_gestiones_modelo.php");

	$objGestiones = new sistema_gestiones_modelo();
	$xmlTabla = $objGestiones->cargarIdioma($MODULO,$IDIOMA);
	
	$objGestiones->cargarUsuarioSistema($SISUSER);

	$filtros = array("idModulo" => $IDFICHA);
	$listarTabla = $objGestiones->listar($filtros);		
	
	
	?>	

<div class='x_panel' style='height: auto;'>
	<div class='x_title'>
		<h2>
			<?=$xmlFormulario->subMenusTitulos->gestiones?><small></small>
		</h2>										
		<div class='clearfix'></div>
	</div>
	<div class='card-box table-responsive'>
		<table id='datatable3'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
			<thead>
				<tr>
					<th><?=$xmlTabla->campos->idRegistro?></th>
					<th><?=$xmlTabla->campos->nombre?></th>
					<th><?=$xmlTabla->campos->descripcion?></th>
					<th><?=$xmlTabla->campos->estado?></th>
					<th><?=$xmlTabla->campos->ficha?></th>
					<th><?=$xmlTabla->campos->acciones?></th>	
				</tr>
			</thead>								
			<tbody>
<?php 								
		foreach ($listarTabla['registros'] as $resultado){
			$idRegistro = $resultado['idRegistro'];
			
?>
			<tr>
				<td scope='row'><?=$idRegistro?></td>
				<td><?=$resultado['nombre']?></td>
				<td><?=$resultado['descripcion']?></td>
				<td><?=$resultado['estado']?></td>					
				<td>
		
					<form method='POST' action='sistema.php' class='btn-group'>
						<input type='hidden' name='integracion' value='<?=$INTEGRACION?>'>	
						<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
						<input type='hidden' name='gestion' value='<?=$GESTION?>'>
						<input type='hidden' name='formulario' value='gestionFicha'>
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
						<button  class='btn btn-success btn-xs' onclick='modalValidadorClave("gestionActivar",<?=$idRegistro?>,"<?=$xmlTabla->modals->activarGestion?>")'>
							<i class='fa fa-arrow-up m-right-xs'></i><?= $xmlTabla->botones->activar?>
						</button>
						<button  class='btn btn-warning btn-xs' onclick='modalValidadorClave("gestionDesactivar",<?=$idRegistro?>,"<?=$xmlTabla->modals->desactivarGestion?>")'>
							<i class='fa fa-arrow-down m-right-xs'></i><?=$xmlTabla->botones->desactivar?>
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
