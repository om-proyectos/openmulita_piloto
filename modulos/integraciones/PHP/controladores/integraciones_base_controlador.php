<?php
	/*

	 */
	require_once("modulos/sistema/PHP/controladores/sistema_sistema_controlador.php");
	require_once("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	require_once("modulos/sistema/PHP/modelos/sistema_usuariosCategorias_modelo.php");
	require_once("modulos/sistema/PHP/modelos/sistema_usuariosAsociacionCategorias_modelo.php");
	require_once("modulos/sistema/PHP/modelos/sistema_acciones_modelo.php");

	class integraciones_base_controlador extends sistema_sistema_controlador{
	
		public function procesar(){

			if(isset($this->accion) && $this->accion != "" && $this->modulo != "perfil"){

				$this->objTransaccion->constructor($this->idUsuario);
				$respuesta = $this->objTransaccion->ingresarTransaccion($this->modulo, $this->gestion, $this->accion,$this->codigoTransaccion);
				if($respuesta == "1009" ){
					$this->respuesta = '1009';
					if(isset($this->formulario) && $this->formulario != ""){
						$pemiso = $this->formulario;
						$metodo = "accion_".$this->formulario;	
					}
				}elseif($respuesta == "1001"){
					$this->respuesta = '1001';
					if(isset($this->formulario) && $this->formulario != ""){
						$pemiso = $this->formulario;
						$metodo = "accion_".$this->formulario;	
					}
				}else{

					$pemiso = $this->accion;
					$metodo = "accion_".$this->accion;
				
				}
				
			}elseif((isset($this->formulario) && $this->formulario != "") || (isset($this->accion) && $this->accion != "")){
				/*
					Entro en esta seccion si el en for
				*/
				$pemiso = $this->accion;
				$metodo = "accion_".$this->accion;
				if($this->accion == ""){                
					$pemiso = $this->formulario;
					$metodo = "accion_".$this->formulario;	

				}
			}

			if(method_exists (get_class($this) , $metodo)){
				$this->respuesta = $this->$metodo();	
			}else{
				$this->accion_dashboard();	
			}

			// En caso de ser accion se completa el proceso
			if(isset($this->accion) && $this->accion != "" ){
				$this->objTransaccion->finalizarTransaccion($this->codigoTransaccion, $this->mensaje, $this->respuesta);
			}

		}


		public function accion_dashboard(){

			$this->renderizar('integracion_dashboard');

		}			

		public function accion_usuarioFicha(){

			$this->renderizar('integraciones_base_usuarios_ficha');

		}	

		public function accion_categoriasFicha(){

			$this->renderizar('integracion_dashboard');

		}	


		public function accion_usuariosIngresar(){
	
			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->constructor($this->arrayDatos,$this->idUsuario);
			$this->respuesta = $objUsuario->ingresar();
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




		

	}

?>