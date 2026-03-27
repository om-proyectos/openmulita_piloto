<?php 

	include_once("modulos/sistema/PHP/modelos/sistema_acciones_modelo.php");
	$objAcciones = new sistema_acciones_modelo();
	
	$objAcciones->cargarUsuarioSistema($SISUSER);

	$filtros = array("idModulo" => $IDFICHA);
	$listarTabla = $objAcciones->listar($filtros);
		
?>	

	
<div class='x_panel' style='height: auto;'>
	<div class='x_title'>
		<h2>
			<?=$xmlFormulario->subMenusTitulos->acciones?><small></small>
		</h2>										
		<div class='clearfix'></div>
	</div>
	<div class='card-box table-responsive'>
		<table id='datatable3'  data-order='[[ 0, "desc" ]]' class='table table-striped table-bordered' style='width: 100%'>
			<thead>
				<tr>
					<th><?=$xmlFormulario->campos->idRegistro?></th>
					<th><?=$xmlFormulario->campos->nombre?></th>
					<th><?=$xmlFormulario->campos->gestion?></th>
					<th><?=$xmlFormulario->campos->descripcion?></th>	
					<th><?=$xmlFormulario->campos->estado?></th>	
					<th><?=$xmlFormulario->campos->ficha?></th>
					<th><?=$xmlFormulario->campos->accion?></th>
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
					<td><?=$resultado['gestion']?></td>
					<td><?=$resultado['descripcion']?></td>	
					<td><?=$resultado['estado']?></td>			
					<td>
			
						<form method='POST' action='sistema.php' class='btn-group'>
							<input type='hidden' name='integracion' value='<?=$INTEGRACION?>'>	
							<input type='hidden' name='modulo' value='<?=$MODULO?>'>	
							<input type='hidden' name='gestion' value='<?=$GESTION?>'>
							<input type='hidden' name='formulario' value='accionFicha'>
							<input type='hidden' name='retorno' value='<?=$FORMULARIO?>'>
							<input type='hidden' name='idFicha' value='<?=$idRegistro?>'>
							<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>	
							<button type='submit' class='btn btn-primary btn-xs'>
								<i class='fa fa-folder'></i>
								<?=$xmlFormulario->botones->ficha?>
							</button>
						</form>					
					</td>							
					<td>
<?php		
				if( $resultado['idEstado']==1 || $resultado['idEstado']==2 || $resultado['idEstado']==3 || $resultado['idEstado']==5){			
?>								
					<button  class='btn btn-success btn-xs' onclick='modalValidadorClave("accionActivar",<?=$idRegistro?>,"<?=$xmlFormulario->modals->activarAccion;?>")'>
						<i class='fa fa-arrow-up m-right-xs'></i><?=$xmlFormulario->botones->activar?>
					</button>
					<button  class='btn btn-warning btn-xs' onclick='modalValidadorClave("accionDesactivar",<?=$idRegistro?>,"<?=$xmlFormulario->modals->desactivarAccion?>")'>
						<i class='fa fa-arrow-down m-right-xs'></i><?=$xmlFormulario->botones->desactivar?>
					</button>
<?PHP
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