<?php 

	include("configuracion/globales.php");
	include_once("modulos/sistema/PHP/modelos/sistema_gestiones_modelo.php");
	include_once("modulos/sistema/PHP/modelos/sistema_acciones_modelo.php");
	
	$objAcciones = new sistema_acciones_modelo();
	$xmlTabla = $objAcciones->cargarIdioma($MODULO,$IDIOMA);
	
	$objAcciones->cargarUsuarioSistema($SISUSER);

	$filtros = array("idGestion" => $IDFICHA);
	$listarTabla = $objAcciones->listar($filtros);
	
?>	

	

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
						
			switch ($resultado['idEstado']){
				case 1:
				case 3:
					$boton 		= $xmlTabla->botones->activar;
					$accion 	= "accionActivar";
					$nombreA 	= 'fa fa-arrow-up';
					$btnColor 	= 'btn btn-success';
					$titulo 	= $xmlTabla->modals->activarAccion;
					break;
				case 2:
				case 5:
					$boton 		= $xmlTabla->botones->desactivar;
					$accion 	= "accionDesactivar";
					$nombreA 	= 'fa fa-arrow-down';
					$btnColor 	= 'btn btn-warning';
					$titulo 	= $xmlTabla->modals->desactivarAccion;
					break;
			}
			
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
						<input type='hidden' name='formulario' value='accionFicha'>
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
	