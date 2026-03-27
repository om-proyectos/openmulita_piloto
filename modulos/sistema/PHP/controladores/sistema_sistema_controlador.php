<?php
	
	require_once ("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_usuarios_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_usuariosTransacciones_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_permisos_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_modulos_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_gestiones_modelo.php");
	require_once ("modulos/sistema/PHP/modelos/sistema_acciones_modelo.php");
	include_once("web/PHP/alertas_modelo.php");
	
	class sistema_sistema_controlador{
		
		// Es el modulo que se encuentra
		protected $modulo;
		// es la gestion de el sistema que se esta trabajanado
		protected $gestion;
		// Es el parametro que indica la accion la accion que se va a tomar
		protected $accion;
		// Es el parametro que nos va a indicar que formulario vamos a ir
		protected $formulario;
		// Es donde se contiene los datos del usuario
		protected $arrayDatos;
		// es el idioma a emplearse
		protected $idioma;
		// Es la respuesta a la accion
		protected $respuesta;
		// Es el mensaje obtenido de la respuesta
		protected $mensaje;
		// Es el identificador de el usuario que esta realizando cambios en el sistema
		protected $idUsuario;
		// es la clave a validar 
		protected $clave;
		// Es el codigo de transaccion para evitar repetidos y marcar los movimientos de los usuarios
		protected $codigoTransaccion;
		// Objeto transaccion
		protected  $objTransaccion;
		// ES el objeto de permisos
		protected $objPermiso;
		
		public function constructor($modulo,$gestion,$accion,$formulario,$arrayDatos,$idioma,$idUsuario,$clave = '', $codigo=''){
			
			$this->modulo 		= $modulo;
			$this->gestion		= $gestion;
			$this->accion		= $accion;
			$this->formulario	= $formulario;
			$this->arrayDatos	= $arrayDatos;
			$this->idioma		= $idioma;
			$this->respuesta	= null;
			$this->idUsuario	= $idUsuario;
			$this->clave		= $clave ;
			$this->codigoTransaccion = $codigo;
			$this->objPermiso 		= new sistema_permisos_modelo();
			$this->objTransaccion 	= new sistema_usuariosTransacciones_modelo();
			$this->mensaje 		= "";
				
		}

		public function obtenerMensaje(){
			return $this->mensaje;
		}
		public function obtenerRespuesta(){
			return $this->respuesta;
		}
			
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
				if($this->controlPermiso($pemiso)){
					$this->respuesta = $this->$metodo();					
				}else{
					$this->respuesta = '1002';
				}
			}
			// En caso de ser accion se completa el proceso
			if(isset($this->accion) && $this->accion != "" ){
				$this->objTransaccion->finalizarTransaccion($this->codigoTransaccion, $this->mensaje, $this->respuesta);
			}
			// Finalizo la trasaccion
			
		}

		public function accion_dashboardGeneral(){

			$this->renderizar('sistema_dashboard');
		}	

		public function accion_modulosListar(){

			$this->renderizar('sistema_modulos_tabla');
		}	

		public function accion_moduloFicha(){

			$this->renderizar('sistema_modulos_ficha');
		}
		public function accion_moduloFichaHistorial(){

			$this->renderizar('sistema_modulos_fichaHistorial');
		}

		public function accion_gestionesListar(){

			$this->renderizar('sistema_gestiones_tabla');
		}

		public function accion_gestionFicha(){

			$this->renderizar('sistema_gestiones_ficha');
		}

		public function accion_gestionFichaHistorial(){

			$this->renderizar('sistema_gestiones_fichaHistorial');
		}


		public function accion_accionesListar(){

			$this->renderizar('sistema_acciones_tabla');
		}
		public function accion_accionFicha(){

			$this->renderizar('sistema_acciones_ficha');
		}	
		public function accion_accionFichaHistorial(){

			$this->renderizar('sistema_modulos_fichaHistorial');
		}			

		

		public function accion_moduloActivar(){

			$objModulo = new sistema_modulos_modelo();
			$objModulo->constructor($this->arrayDatos,$this->idUsuario);			
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objModulo -> cambioEstado(2);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
			
		}
			
		public function accion_moduloDesactivar(){

			$objModulo = new sistema_modulos_modelo();
			$objModulo->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objModulo->cambioEstado(3);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
		}

		public function accion_gestionActivar(){

			$objGestion = new sistema_gestiones_modelo();
			$objGestion->constructor($this->arrayDatos,$this->idUsuario);	
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objGestion->cambioEstado(2);
			}else{
				$this->respuesta = '1004';
			}
			$this->renderFormularios();
			

		}

		public function accion_gestionDesactivar(){

			$objGestion = new sistema_gestiones_modelo();
			
			$objGestion->constructor($this->arrayDatos,$this->idUsuario);	
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objGestion->cambioEstado(3);
			}else{
				$this->respuesta = '1004';
			}	
			$this->renderFormularios();

		}

		public function accion_accionActivar(){

			$objAccion = new sistema_acciones_modelo();
			$objAccion->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objAccion->cambioEstado(2);
			}else{
				$this->respuesta = '1004';
			}	
			$this->renderFormularios();

		}

		public function accion_accionDesactivar(){

			$objAccion = new sistema_acciones_modelo();
			$objAccion->constructor($this->arrayDatos,$this->idUsuario);
			if($this->validadorClave($this->clave)){
				$this->respuesta = $objAccion->cambioEstado(3);
			}else{
				$this->respuesta = '1004';
			}	
			$this->renderFormularios();
			// Formulario al que retorno			
		}

		public function respuesta(){

		}

		public function alertas($parametro){
			// Funcion que se encarga de  carga el mensaje correspondiendo la accion que se esta intentando ejecutar o
			// al formuario que se esta intentando acceder
			
		}
		
		public function controlPermiso($accion){
			/*
			 * Este metodo recive la clave de validar el usuario
			 *
			 * */
			
			if($accion == "perfilModificar" || $accion == "perfilCambioClave"){
				/*
					En caso de ser editar perfil devolvemos un true por que todos los usuarios pueden editar si perfil
				*/
				return TRUE;
			}
			// Validamos los permiso de los usuarios 
			$pemisosUsuario = $this->objPermiso->validarPermisoUsuario($this->idUsuario, $this->modulo, $this->gestion, $accion);
			// Se controla que el usuario sea desarrollador o tenga permiso para ingresar al formulario o realizar la accion
			if($pemisosUsuario==1000){
				return TRUE;
			}else{
				return FALSE;
			}
				
		}
		
		public function validadorClave(){
			/*
			 * Este metodo recive la clave de validar el usuario
			 * 
			 * */		
			$objUsuario = new sistema_usuarios_modelo();
			$objUsuario->cargar($this->idUsuario);
			$respuesta = $objUsuario->validacionClaveControler($this->clave);
			return $respuesta;
				
		}
		
		public function renderizar($archivo){

			if($this->respuesta != "" && $this->accion != ""){
			
				$objSistema = new sistema_sistema_modelo();
				$objSistema->constructor($this->arrayDatos,$this->idUsuario);
				$xmlMensaje = $objSistema->alertasIdioma($this->modulo,$this->gestion,$this->idioma,$this->accion,$this->respuesta);
				$this->mensaje = "$xmlMensaje";
				$objAlerta = new alertas_modelo();
				$objAlerta->mostrar($xmlMensaje,$this->respuesta);

			}	
			include("modulos/".$this->modulo."/PHP/vistas/".$archivo.".php");

		}
		
		
		public function renderFormularios(){
			
			$pemiso = $this->formulario;
			$metodo = "accion_".$this->formulario;	
			if(method_exists (get_class($this) , $metodo)){				
				$this->$metodo();
			}else{
				$dashboard = $this->modulo."_dashboard";
				$this->renderizar($dashboard);
			}

		}
		
		
		
		
	}

?>