<?php
	/*Creada por Damian Delgado
	 * 
	 * Esta clase se encarga de administrar los movimientos de la base de las usuarios 
	 * 
	 */
	require_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");

	class perfil_usuarios_modelo extends sistema_usuarios_modelo{
		
		
//*************************************************************************************************************************************************//
//******************************************************/  Ingresamos el Registro  /***************************************************************//
//*************************************************************************************************************************************************//
		
		// Metodo para Ingresar el usuario por primera ves 
		public function ingresar(){
			
		} 
		
		//Metodo usado para gardar los cambio echos en el usuario excepto la clave
		public function guardar(){
			
			$this->idTipoEdicion = 2;
			$preparate = "SELECT fun_sistema_usuarios_editar(:idUsuario, :mail, :imagen, :descripcion, :idTipoEdicion , :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array('idUsuario' => $this->idUsuario,
					'mail' => $this->mail,
					'imagen' => $this->imagen,
					'descripcion' => $this->descripcion,
					'idTipoEdicion' => $this->idTipoEdicion,
					'motivo' => $this->motivo,
					'sisUsuarios' => $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
		
		}
		
		
		// Metodo que se encarga de cambiar los estados del usuario
		public function cambioEstado($estado){
				
		}


		public function reseteoClave(){
		
		}		
		
		
//*************************************************************************************************************************************************//
//**********************************************************/  Login  /****************************************************************************//
//*************************************************************************************************************************************************//
		
		public function loginUsuario(){
			
		}


		public function listaSelect($filtros = array()){
			
			$sql = "SELECT	su_idUsuario,
							su_nombreUsuario 
						FROM sistema_usuarios 
						WHERE su_idUSuario!=1 
						AND su_idEstado!='1' 
						AND su_idEstado!='4' 
						ORDER BY su_nombreUsuario";
			$lista = $this->traerResultado($sql, []);				
			while($resultado = $lista->fetch_assoc()){
		
				$id = $resultado['su_idUsuario'];
				$nombre = $resultado['su_nombreUsuario'];
				if($idUsuario==$id){
					echo("
							<option value='$id' selected>$nombre</option>
					");
				}else{
					echo("
							<option value='$id'>$nombre</option>
					");
				}
			}
		}
		
		
		public function listaSelectCategoria($idCategoria){
			/*
			 * Este metodo statico se encarga de imprimir en pantalla los campos de un select
			 * para que el usuario puede elegir una opcion.
			 * */		
			$sql = "SELECT	suc_idUsuarioCategoria,
							suc_nombreUsuarioCategoria 
						FROM sistema_usuarios_categorias 
						ORDER BY suc_nombreUsuarioCategoria";
			$lista = $this->traerResultado($sql);				
			while($resultado=$lista->fetch_assoc()){
				
				$id		= $resultado['suc_idUsuarioCategoria'];
				$nombre	= $resultado['suc_nombreUsuarioCategoria'];
				
				$seleccionada='';
				if($idCategoria==$id){
					$seleccionada = 'selected';
				}
				echo("
						<option value='$id' $seleccionada >$nombre</option>
				");				
			}
		}

//*************************************************************************************************************************************************//
//**********************************************************/  Idiomas  /**************************************************************************//
//*************************************************************************************************************************************************//


	
	}
?>		