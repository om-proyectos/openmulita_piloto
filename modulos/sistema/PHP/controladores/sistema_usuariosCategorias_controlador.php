<?php
	/*
	 * Este controlador va gestionar el comportamientos de los usuarios y sus categorias
	 * utilizando 3 modelos modelo_usuarios,modelo_usuariosCategorias,modelo_usuariosAsociacionCategorias
	 */
	require_once ("modulos/sistema/PHP/controladores/sistema_sistema_controlador.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_usuariosCategorias_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_usuariosAsociacionCategorias_modelo.php");
		
	class sistema_usuariosCategorias_controlador extends sistema_sistema_controlador{
	

		public function accion_usuariosCategoriasIngresar(){

			if(isset($this->arrayDatos['nombre']) && $this->arrayDatos['nombre'] != ""){
				$objCategoria = new sistema_usuariosCategorias_modelo();
				$objCategoria->constructor($this->arrayDatos,$this->idUsuario);
				$this->respuesta = $objCategoria->ingresar();
			}
			$this->renderFormularios();

		}	

		public function accion_usuariosCategoriasModificar(){

			$objCategoria = new sistema_usuariosCategorias_modelo();
			$objCategoria->constructor($this->arrayDatos,$this->idUsuario);
			$this->respuesta = $objCategoria->guardar();
			$this->renderFormularios();

		}	

		public function accion_usuariosCategoriasActivar(){

			$objCategoria = new sistema_usuariosCategorias_modelo();
			$objCategoria->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objCategoria->cambioEstado(2);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
		}	

		public function accion_usuariosCategoriasDesactivar(){

			$objCategoria = new sistema_usuariosCategorias_modelo();
			$objCategoria->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objCategoria->cambioEstado(3);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
		}	

		public function accion_usuariosCategoriasBorrar(){

			$objCategoria = new sistema_usuariosCategorias_modelo();
			$objCategoria->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objCategoria->cambioEstado(4);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
		}	

		public function accion_usuariosCategoriasReactivar(){

			$objCategoria = new sistema_usuariosCategorias_modelo();
			$objCategoria->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objCategoria->cambioEstado(5);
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

			$this->objPermiso->constructor($this->arrayDatos, $this->idUsuario);
			$this->respuesta = $this->objPermiso->ingresarPermisoCategoria();

			$this->renderFormularios();
		}	

		public function accion_permisosActivar(){

			$this->objPermiso->constructor($this->arrayDatos, $this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $this->objPermiso->cambioEstadoCategoria(2);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
		}	

		public function accion_permisosDesactivar(){

			$this->objPermiso->constructor($this->arrayDatos, $this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $this->objPermiso->cambioEstadoCategoria(3);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
			
		}	

		public function accion_usuariosCategoriasFicha(){

			$this->renderizar('sistema_usuariosCategorias_ficha');
		}	
		public function accion_usuariosCategoriasFichaHistorial(){

			$this->renderizar('sistema_usuariosCategorias_fichaHistorial');
		}	
		public function accion_usuariosCategoriasListar(){

			$this->renderizar('sistema_usuariosCategorias_tabla');
		}	
			
	}

?>