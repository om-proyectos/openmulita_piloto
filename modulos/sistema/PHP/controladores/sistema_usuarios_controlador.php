<?php
	/*
	 * Este controlador va gestionar el comportamientos de los usuarios y sus categorias
	 * utilizando 3 modelos modelo_usuarios,modelo_usuariosCategorias,modelo_usuariosAsociacionCategorias
	 */
	require_once ("modulos/sistema/PHP/controladores/sistema_sistema_controlador.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_usuariosCategorias_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_usuariosAsociacionCategorias_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_acciones_modelo.php");
	
	
	class sistema_usuarios_controlador extends sistema_sistema_controlador{
	

		public function accion_usuariosIngresar(){


			if(isset($this->arrayDatos['nombre']) && $this->arrayDatos['nombre'] != ""){
				
				$objUsuario = new sistema_usuarios_modelo();
				$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
				$this->respuesta = $objUsuario->ingresar();

			}
			$this->renderFormularios();

		}	

		public function accion_usuariosModificar(){

			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			$this->respuesta = $objUsuario->guardar();
			$this->renderFormularios();

		}	

		public function accion_usuariosActivar(){

			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objUsuario -> cambioEstado(2);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();

		}	

		public function accion_usuariosDesactivar(){

			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objUsuario -> cambioEstado(3);
			}else{
				$this->respuesta = '1004';
			}	
			$this->renderFormularios();

		}	

		public function accion_usuariosBorrar(){

			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objUsuario -> cambioEstado(4);
			}else{
				$this->respuesta = '1004';
			}	
			$this->renderFormularios();
		}	

		public function accion_usuariosReactivar(){

			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objUsuario -> cambioEstado(5) ;
			}else{
				$this->respuesta = '1004';
			}	
			$this->renderFormularios();
		}	


		public function accion_usuariosActivarVarios(){

			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$arrayPost = $_POST;
				foreach ($arrayPost AS $clave => $varios){	
					if(stripos($clave, "usu_") !== false){	
						$this->arrayDatos['idRegistro'] = str_replace("usu_", "", $clave);
						$objUsuario->constructor($this->arrayDatos, $this->idUsuario);
						$objUsuario->cambioEstado(2);	
					}
				}
				$this->respuesta = '1000';
			}else{
				$this->respuesta = '1004';
			}	
			$this->renderFormularios();
		}	


		public function accion_usuariosDesactivarVarios(){

			$objUsuario = new sistema_usuarios_modelo();
			if($this->validadorClave($this->clave)){
				$arrayPost = $_POST;
				foreach ($arrayPost AS $clave => $varios){	
					if(stripos($clave, "usu_") !== false){	
						$this->arrayDatos['idRegistro'] = str_replace("usu_", "", $clave);
						$objUsuario->constructor($this->arrayDatos, $this->idUsuario);
						$objUsuario->cambioEstado(3);	
					}
				}
				$this->respuesta = '1000';
			}else{
				$this->respuesta = '1004';
			}	
			$this->renderFormularios();
		}	


						



		public function accion_usuariosResetearClave(){

			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objUsuario -> reseteoClave();
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
		}	

		public function accion_asociacionCategoriaIngresar(){

			$objUsuAsociacionCat = new sistema_usuariosAsociacionCategorias_modelo();
			$objUsuAsociacionCat->constructor($this->arrayDatos,$this->idUsuario);
			$this->respuesta = $objUsuAsociacionCat->ingresar();
			$this->renderFormularios();
		}	

		public function accion_asociacionCategoriaActivar(){

			$objUsuAsociacionCat = new sistema_usuariosAsociacionCategorias_modelo();
			$objUsuAsociacionCat->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objUsuAsociacionCat->cambioEstado(2);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
		}	

		public function accion_asociacionCategoriaDesactivar(){

			$objUsuAsociacionCat = new sistema_usuariosAsociacionCategorias_modelo();
			$objUsuAsociacionCat->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objUsuAsociacionCat->cambioEstado(3);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
		}	

		public function accion_permisosIngresar(){

			//En caso que tengamos que ingresar todos los permisos de la gestion
			if(isset($this->arrayDatos['idPermiso']) && $this->arrayDatos['idPermiso'] == "todos"){

				$objAcciones = new sistema_acciones_modelo();
				$filtros = array("idModulo" => $this->arrayDatos['idModulo'], "idGestion" => $this->arrayDatos['idGestion']);
				$listaAcciones = $objAcciones->listaSelect($filtros);
				foreach ($listaAcciones AS $lista){
					$this->arrayDatos['idPermiso'] = $lista['idRegistro'];
					$this->objPermiso->constructor($this->arrayDatos, $this->idUsuario);
					$this->objPermiso->ingresarPermisoUsuario();	
				}
				$this->respuesta = 1000;
				$this->renderFormularios();
				
			}else{
				$this->objPermiso->constructor($this->arrayDatos, $this->idUsuario);
				$this->respuesta = $this->objPermiso->ingresarPermisoUsuario();
				$this->renderFormularios();
			}
		}	

		public function accion_permisosActivar(){

			$this->objPermiso->constructor($this->arrayDatos, $this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $this->objPermiso->cambioEstadoUsuario(2);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
		}	

		public function accion_permisosDesactivar(){

			$this->objPermiso->constructor($this->arrayDatos, $this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $this->objPermiso->cambioEstadoUsuario(3);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
		}	
		public function accion_usuarioLoginIngresar(){

			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			$this->respuesta = $objUsuario->loginUsuarioIngresar();
			$this->renderFormularios();
		}	
		public function accion_usuarioLoginModificar(){

			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			$this->respuesta = $objUsuario->loginUsuarioGuardar();	
			$this->renderFormularios();
		}	


		public function accion_usuarioLoginBorrar(){

			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objUsuario->loginUsuarioCambioEstado(4);
			}else{
				$this->respuesta = '1004';
			}	
			$this->renderFormularios();
		}	



		public function accion_usuarioFicha(){

			$this->renderizar('sistema_usuarios_ficha');
		}	

		public function accion_usuarioFichaHistorial(){

			$this->renderizar('sistema_usuarios_fichaHistorial');
		}

		public function accion_usuariosListar(){

			$this->renderizar('sistema_usuarios_tabla');
		}

		public function accion_usuariosTransaccionesListar(){

			$this->renderizar('sistema_usuarios_tabla_transacciones');
		}
		
		public function accion_usuariosLoginListar(){

			$this->renderizar('sistema_usuarios_tabla_login');
		}

	}

?>