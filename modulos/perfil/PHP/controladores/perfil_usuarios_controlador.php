<?php
	/*
	 * Este controlador va gestionar el comportamientos de los usuarios y sus categorias
	 * utilizando 3 modelos modelo_usuarios,modelo_usuariosCategorias,modelo_usuariosAsociacionCategorias

	modulos/perfil/PHP/controladores\perfil_usuarios_controlador.php
	modulos/perfil/PHP/controladores/perfil_usuarios_controlador.phpEl fichero no existe 

	 */
	require_once ("modulos/sistema/PHP/controladores/sistema_sistema_controlador.php");
	require_once ("modulos/perfil/PHP/modelos/perfil_usuarios_modelo.php");
	
	
	class perfil_usuarios_controlador extends sistema_sistema_controlador{
	

		public function accion_perfilModificar(){	

			$objUsuario = new perfil_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			$this->respuesta = $objUsuario->guardar();
			$this->renderizar('perfil_usuarios_formulario_ficha');
 
		}

		public function accion_usuariosActivar(){	

			$objUsuario = new perfil_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objUsuario->cambioEstado(2);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderizar('perfil_usuarios_formulario_ficha');
		}

		public function accion_usuariosDesactivar(){	

			$objUsuario = new perfil_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objUsuario -> cambioEstado(3);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderizar('perfil_usuarios_formulario_ficha');
		}

		public function accion_perfilCambioClave(){

			$objUsuario = new perfil_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			$claves = array();
			$claves["anteriror"]    = $this->arrayDatos['passClaveVieja'];
			$claves["nueva"]        = $this->arrayDatos['passClaveNueva'];					
			$this->respuesta = $objUsuario->cambioClave($claves);
			$this->renderizar('perfil_usuarios_formulario_ficha');

		}

		public function accion_perfilFicha(){

			$this->renderizar('perfil_usuarios_formulario_ficha');
		}

		public function accion_usuarioFichaHistorial(){

			$this->renderizar('perfil_usuarios_formulario_fichaHistorial');
		}
		

	
	}

?>