<?php
	/*Creada por Damian Delgado
	 * 
	 * Esta clase se encarga de administrar los movimientos de la base de las usuarios 
	 * 
	 */
	require_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

	class sistema_usuarios_modelo extends sistema_sistema_modelo{
		
		//Id del usuari
		protected $idUsuario;
		//nombre dle usuario e identificador unico
		protected $nombre;
		//Direccion de correo electronico
		protected $mail;
		//Clave del usuario para ingresar sistema 
		protected $clave;
		//Imagen de avatar 
		protected $imagen;
		//ES la descripcion del usaurio
		protected $descripcion;
		//estado en que se encuentra el usuarios (por el momento solo se encuentra 2 estado "Activo" o "Inactivo")
		protected $idEstado;
		//Motivo por que se realizo el cambio
		protected $motivo;
		//Fecha que se ingreso el usuario
		protected $fechaIngreso;
		//Fecha que se Modifico  el usuario
		protected $fechaEdicion;
		// Usuario que ingro al usuario
		protected $usuarioIngreso;
		// Usuario que modifico al usuario
		protected $usuarioEdito;
//--------------------------- LOGIN-------------------------------------//
		// Identificador del login
		protected $idLogin;
		// Fecha que se realizo el login
		protected $fechaLogin;
		// hora que se realizo el login
		protected $horaLogin;
		// el tipo de login que se realizo
		protected $tipoLogin;
		
//*************************************************************************************************************************************************//
//***************************************************************/  CONSTRUCTOR  /*****************************************************************//
//*************************************************************************************************************************************************//
		
		
		//Contructor de la clase donde cargan las variables
		public function constructor($usuario,$idUsuario=null){	
			
			$this->idUsuario 	= $this->validarEntrada($usuario,'idRegistro');
			$this->nombre 		= $this->validarEntrada($usuario,'nombre');
			$this->mail 		= $this->validarEntrada($usuario,'mail');
			$this->clave 		= $this->validarEntrada($usuario,'clave');
			$this->descripcion 	= $this->validarEntrada($usuario,'descripcion');
			$this->idEstado 	= $this->validarEntrada($usuario,'idEstado');
			$this->motivo 		= $this->validarEntrada($usuario,'motivo');
			$this->imagen 		= $this->validarEntrada($usuario,'imagen');
			$this->sisUsuarios 	= $idUsuario;
			$this->modelo 		= "sistema_usuarios";
			$this->idLogin 		= $this->validarEntrada($usuario,'idLogin');
			$this->fechaLogin 	= $this->validarEntrada($usuario,'fechaLogin');
			$this->horaLogin 	= $this->validarEntrada($usuario,'horaLogin');
			$this->tipoLogin 	= $this->validarEntrada($usuario,'tipoLogin');
		}
		
//*************************************************************************************************************************************************//
//***********************************************************/  Cargamos datos   /*****************************************************************//
//*************************************************************************************************************************************************//
		
		//Cargamos el usuario
		public function cargar($idUsuario){
		
			$preparate = "SELECT 	su_idUsuario, 
							su_nombreUsuario, 
							su_mailUsuario, 
							su_imagenUsuario, 
							su_descripcionUsuario, 
							se_nombreEstado, 
							su_idEstado, 
							su_motivoUsuario,
							su_claveUsuario
						FROM sistema_usuarios su
						INNER JOIN sistema_estados ON se_idEstado = su_idEstado
						WHERE su_idUsuario= :idUsuario";			
			$arrayDatos = array('idUsuario' => $idUsuario);
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$lista = $listaPdo['registros'];
			foreach ( $lista as $resultado){
				$this->idUsuario = $resultado['su_idUsuario'];
				$this->nombre = $resultado['su_nombreUsuario'];
				$this->mail = $resultado['su_mailUsuario'];
				$this->descripcion = $resultado['su_descripcionUsuario'];
				$this->nombreEstado = $resultado['se_nombreEstado'];
				$this->idEstado = $resultado['su_idEstado'];
				$this->imagen = $resultado['su_imagenUsuario'];
				$this->motivo = $resultado['su_motivoUsuario'];
				$this->clave = $resultado['su_claveUsuario'];
			}	
		}		
			
//*************************************************************************************************************************************************//
//***********************************************/  Devolvovemos los datos obtenidos  /************************************************************//
//*************************************************************************************************************************************************//
		
		public function obtenerID(){
			return $this->idUsuario;
		}		
		public function obtenerNombre(){				
			return $this->nombre;	
		}
		public function obtenerDescripcion(){
			return $this->descripcion;
		}
		public function obtenerIDEstado(){				
			return $this->idEstado;	
		}
		public function obtenerMotivo(){
			return $this->motivo;
		}
		public function obtenerFechaIngreso(){
			return $this->fechaIngreso;
		}
		public function obtenerFechaEdicion(){
			return $this->fechaEdicion;
		}
		public function obtenerUsuarioIngreso(){
			return $this->usuarioIngreso;
		}
		public function obtenerUsuarioEdito(){
			return $this->usuarioEdito;
		}
		public function obtenerImagen(){
			return $this->imagen;
		}
		public function obtenerMail(){
			return $this->mail;
		}		
		
		
//*************************************************************************************************************************************************//
//**********************************************************/  Acciones  /*************************************************************************//
//*************************************************************************************************************************************************//

		// Metodo para Ingresar el usuario por primera ves 
		public function ingresar(){
				
			$retorno = 0;
			$clave = $this->codificacionClave($this->clave);
			$this->idEstado = 1;
			$this->idTipoEdicion = 1;
			$preparate = "SELECT fun_sistema_usuarios_ingresar(:nombre, :mail, :clave, :imagen, :descripcion, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios, 'estandar') AS funcion_retorno;";
			$arrayDatos = array('nombre'		=> $this->nombre,
								'mail'			=> $this->mail,
								'clave'			=> $clave,								
								'imagen'		=> $this->imagen,
								'descripcion'	=> $this->descripcion,
								'idEstado' 		=> $this->idEstado,
								'idTipoEdicion' => $this->idTipoEdicion,
								'motivo' 		=> $this->motivo,
								'sisUsuarios'	=> $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
				
		} 
		

		//Metodo usado para gardar los cambio echos en el usuario excepto la clave
		public function guardar(){	
			
			$this->idTipoEdicion = 2;
			$preparate = "SELECT fun_sistema_usuarios_guardar( :idUsuario, :mail, :imagen, :descripcion, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array('idUsuario' => $this->idUsuario,
					'mail'			=> $this->mail,
					'imagen'		=> $this->imagen,
					'descripcion'	=> $this->descripcion,
					'idTipoEdicion'	=> $this->idTipoEdicion,
					'motivo' 		=> $this->motivo,
					'sisUsuarios'	=> $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
		
		}
		
		
		// Metodo que se encarga de cambiar los estados del usuario
		public function cambioEstado($estado){
			
			$this->idTipoEdicion = 3;
			$preparate = "SELECT fun_sistema_usuarios_cambioEstado ( :idUsuario, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array(
					'idUsuario' 	=> $this->idUsuario,
					'idEstado' 		=> $estado,
					'idTipoEdicion' => $this->idTipoEdicion,
					'motivo'		=> $this->motivo,
					'sisUsuarios'	=> $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
		
		}
		
		public function reseteoClave(){
			
			$retorno = 0;
			//Se le asigna una clave automaica clave1234
			$this->clave = "clave1234";
			$this->clave = $this->codificacionClave($this->clave);
			$this->idTipoEdicion = 6;
			// se ejecuta la funcion para restablecer la clave
			$preparate = "SELECT fun_sistema_usuarios_cambioClave ( :idUsuario, :clave, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array(
							'idUsuario' 	=> $this->idUsuario,
							'clave' 		=> $this->clave,
							'idTipoEdicion' => $this->idTipoEdicion,
							'motivo' 		=> $this->motivo,
							'sisUsuarios' 	=> $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
			
		}
		
		public function cambioClave($claves){
			/**
			 * Este metododo se encarga de cambia la clave de el usuario a traves de el perfil
			 */
			// Primero validamos si la clave anterior es igual a la actual
			$validar = $this->validacionClave($claves);
			if($validar){
				// Una ves validada se codifica la nueva clave
				$claveNueva = $this->codificacionClave($claves["nueva"]);
				// Se ejecuta la funcion(de la base) para que realice la modificacion
				$this->idTipoEdicion = 5;
				$preparate = "SELECT fun_sistema_usuarios_cambioClave ( :idUsuario, :clave, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
				$arrayDatos = array('idUsuario' => $this->idUsuario,
						'clave' => $claveNueva ,
						'idTipoEdicion' => $this->idTipoEdicion,
						'motivo' => $this->motivo,
						'sisUsuarios' => $this->sisUsuarios);
				$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			}else{
				$retorno = 1004;
			}
			return $retorno;
		}
		
				
//*************************************************************************************************************************************************//
//*********************************************************/  Codificacion de clave  /*************************************************************//
//*************************************************************************************************************************************************//

		protected function codificacionClave($clave){

			$longitud = 32;
			$key = "";
			$pattern = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
			$max = strlen($pattern)-1;
			for($i=0;$i < $longitud;$i++) $key .= $pattern[mt_rand(0,$max)];

			$alg1 = substr($key, -5);
			$alg2 = substr($key, 0, -29);
			$clave = base64_encode($clave);
			$clave = md5($clave);
			$clave = $alg2."".$clave."".$alg1;
			return $clave;
			
		}		

//*************************************************************************************************************************************************//
//***********************************************************/  Validados Claves  /****************************************************************//
//*************************************************************************************************************************************************//
	
		public function validacionClave($claves){
			/**
			 * Este metodo se encarga de comprar la clave de verificacion con la que esta en la base 
			 * */
			// Se carga el usuario para traer la clave almacenada
			$this->cargar($this->sisUsuarios);
			// Se le saca caracteres sobrantes a las claves
			$claveVieja = substr($this->clave, 3, -5);
			// Se codifica la clave anterior 	
			$claveAnterior = $this->codificacionClave($claves["anteriror"]);
			// Se quita los caracteres sobrantes 
			$claveAnterior = substr($claveAnterior, 3, -5);
			// Se evaluan si las claves son identicas o no 
			if($claveVieja==$claveAnterior){
				return true;
			}else{
				return false;
			}
		}
		
		
		public function validacionClaveControler($claves){
			/**
			 * Este metodo se encarga de comprar la clave de verificacion con la que esta en la base
			 * */
			// Se le saca caracteres sobrantes a las claves
			$clavePosta = substr($this->clave, 3, -5);
			// Se codifica la clave anterior
			$claveValidacion = $this->codificacionClave($claves);
			// Se quita los caracteres sobrantes
			$claveValidacion = substr($claveValidacion, 3, -5);
			// Se evaluan si las claves son identicas o no
			if($clavePosta==$claveValidacion){
				return true;
			}else{
				return false;
			}
		}
		

		public function obtenerPoderUsuario($idUsuario){
			/*
			 * Esta Funcion se encarga de validad si el usuario es desarrollador
			 * si lo tiene permiso de realizar todas las pruebas disponibles
			 * */
			$preparate = "SELECT su_poder FROM sistema_usuarios WHERE su_idUsuario = :idUsuario;";
			$arrayDatos = array('idUsuario' => $idUsuario);
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$respuesta = $listaPdo['registros'];
			$retorno = $respuesta[0][0];
			return $retorno;
			
		}
		
		
		
//*************************************************************************************************************************************************//
//**********************************************************/  Login  /****************************************************************************//
//*************************************************************************************************************************************************//
		
		public function loginUsuarioIngresar(){
			
			$this->idTipoEdicion = 2;
			$this->idEstado = 2;
			
			$preparate = "SELECT fun_sistema_usuarios_login_ingresar(
							:idUsuario, :horaLogin,  :fechaLogin,  :tipoLogin, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array('idUsuario' => $this->idUsuario,
					'horaLogin' => $this->horaLogin,
					'fechaLogin' => $this->fechaLogin,
					'tipoLogin' => $this->tipoLogin,
					'idEstado' => $this->idEstado,
					'idTipoEdicion' => $this->idTipoEdicion,
					'motivo' => $this->motivo,
					'sisUsuarios' => $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
		
			return $retorno;
			
		}
		
		public function loginUsuarioGuardar(){
			
			$this->idTipoEdicion = 2;
			
			$preparate = "SELECT fun_sistema_usuarios_login_editar (
							:idLogin, :horaLogin,  :fechaLogin,  :tipoLogin, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array('idLogin' => $this->idLogin,
					'horaLogin' => $this->horaLogin,
					'fechaLogin' => $this->fechaLogin,
					'tipoLogin' => $this->tipoLogin,
					'idTipoEdicion' => $this->idTipoEdicion,
					'motivo' => $this->motivo,
					'sisUsuarios' => $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);

			return $retorno;
			
		}
			
		public function loginUsuarioCambioEstado($idEstado){
			
			$this->idTipoEdicion = 3;
			$this->idEstado = $idEstado;
			$preparate = "SELECT fun_sistema_usuarios_login_cambioEstado (
							:idLogin, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array('idLogin' => $this->idLogin,
					'idEstado' => $this->idEstado,
					'idTipoEdicion' => $this->idTipoEdicion,
					'motivo' => $this->motivo,
					'sisUsuarios' => $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
			
		}
		
		public function loginUsuario(){
			/**
			 * Este metodo se encarga de validar el ingreso de usuario al sistema
 			 * 
			 * */	
			$paso = FALSE;
			$preparate = "SELECT su_idUsuario,su_nombreUsuario,su_claveUsuario FROM sistema_usuarios WHERE su_idEstado IN (1,2,5)";
			$arrayDatos = array();
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$lista = $listaPdo['registros'];
			foreach ( $lista as $resultado){
				
				$nombre = $resultado['su_nombreUsuario'];
				$clave = $resultado['su_claveUsuario'];
				$UID = $resultado['su_idUsuario'];
				//Esta la Parte de encriptacion
				$claveEntra = $this->codificacionClave($this->clave);
				//Igualamos las claves
				$claveEntra = substr($claveEntra, 3, -5);
				$clave = substr($clave, 3, -5);
				
				$hora = date("h:i:s");
				$fecha = date("Y-m-d");
				// Valido que el nombre ingresado concuerde con uno de la base 
				if($this->nombre==$nombre){
					// Verifico que la contrase�a concuerde con el nombre
					if($claveEntra==$clave){
						
						// En caso en que usuario y contrase�a sean correctas guardo el ingreso del usuario en la base 
						// Tambien guardo en session el identificador del usuario
						$paso = TRUE;
						@session_start();
						$_SESSION['UUSER'] = $this->nombre;
						$_SESSION['UID'] = $UID;
						
						//echo("Yo paso clave -".$_SESSION['UID']."- Hay variable");
						
						$this->sisUsuarios = $UID;		
						// Verifico el ultimo movimiento que tuvo el logeo 
						$preparate = "SELECT sl_tipoLogin FROM sistema_login WHERE sl_idUsuario = $this->sisUsuarios ORDER BY sl_idLogin DESC LIMIT 1";
						$arrayDatos = array();
						$listaPdo = $this->traerResultado($preparate,$arrayDatos);
						$lista = $listaPdo['registros'];
						if(isset($lista[0][0])){
							$registro = $lista[0][0];
						}
						
						// Verifico si es un movimiento de descaso le agrego el retorno
						$tipoLogin = "Entrada";
						if ( isset($registro) && $registro == "Descanso" ){
							$tipoLogin = "Retorno";
						}
						
						$arrayDatos = array('idUsuario' => $this->sisUsuarios,
								'horaLogin' => $hora,
								'fechaLogin' => $fecha,
								'tipoLogin' => $tipoLogin,
								'idEstado' => 2,
								'idTipoEdicion' => 1,
								'motivo' => "Entrada al sistema por el usuario",
								'sisUsuarios' => $this->sisUsuarios);
												
					}else{
						
						// En caso que la contrase�a no concuerde guardo el login fallido
						$this->sisUsuarios = $UID;
						$arrayDatos = array('idUsuario' => $this->sisUsuarios,
								'horaLogin' => $hora,
								'fechaLogin' => $fecha,
								'tipoLogin' => "Error",
								'idEstado' => 2,
								'idTipoEdicion' => 1,
								'motivo' => "Error al loguearse por el usuario",
								'sisUsuarios' => $this->sisUsuarios);
						$errores = $this->cantidadErroresUsuarioLogin($this->sisUsuarios);	
						// Verifico si hay mas tres intentos erroneo si los hay procedo a bloquear el usuario
						if( $errores >= 3){
							
							$this->idUsuario = $UID;
							$this->motivo = "Errores en el login intento entrar mas de 3 veces con clave incorrecta";
							$this->cambioEstado(6);
							
						}
					}
					$preparate = "SELECT fun_sistema_usuarios_login_ingresar (
							:idUsuario, :horaLogin,  :fechaLogin,  :tipoLogin, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";

					$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
					
				}
				
			}
			return $paso;					
		}
		
		
		public function salidaUsuario($tipoSalida){
			/**
			 * Este metodo se encarga de validar el ingreso de usuario al sistema
			 *
			 * */
			@session_start();
			$this->sisUsuarios = $_SESSION['UID'];
			$hora = date("h:i:s");
			$fecha = date("Y-m-d");
			//echo("EL USER ID QUE SE CARGA $UID");
			$preparate = "SELECT fun_sistema_usuarios_login_ingresar (
				:idUsuario, :horaLogin,  :fechaLogin,  :tipoLogin, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array('idUsuario' => $this->sisUsuarios,
					'horaLogin' => $hora,
					'fechaLogin' => $fecha,
					'tipoLogin' => $tipoSalida,
					'idEstado' => 2,
					'idTipoEdicion' => 1,
					'motivo' => "Salida del sistema por el usuario",
					'sisUsuarios' => $this->sisUsuarios);

			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
		}
		
		public function cantidadErroresUsuarioLogin($idUsuario){
			/*
			 * Trae la cantidad de intentos fallidos despues de la ultima entrada 
			 * exitosa al sistema
			 * */
			$preparate = "SELECT count(sl_idLogin) FROM sistema_login
							WHERE sl_idUsuario = :idUsuario
								AND sl_tipoLogin = 'Error'
								AND sl_fechaIngreso >= (
									SELECT sl_fechaIngreso FROM sistema_login
									WHERE sl_idUsuario = :idUsuarioDos
									AND sl_tipoLogin = 'Entrada'
									ORDER BY sl_fechaIngreso DESC LIMIT 1
									);";
			$arrayDatos = array('idUsuario' => $idUsuario,
								'idUsuarioDos' => $idUsuario);

			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$respuesta = $listaPdo['registros'];
			$retorno = $respuesta[0][0];
			return $retorno;
		}


		public function totalUsuarios(){
			/*
			 * Trae la cantidad de intentos fallidos despues de la ultima entrada 
			 * exitosa al sistema
			 * */
			$preparate = "SELECT count(su_idUsuario) AS total FROM sistema_usuarios";
			$arrayDatos = array();
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$respuesta = $listaPdo['registros'];
			$retorno = $respuesta[0][0];
			return $retorno;
		}


//*************************************************************************************************************************************************//
//**********************************************************/  LISTAS  /***************************************************************************//
//*************************************************************************************************************************************************//

			public function listaSelect($filtros = array()){
					 
				$preparate = "SELECT	su_idUsuario AS idRegistro,
										su_nombreUsuario AS nombre
							FROM sistema_usuarios
							WHERE su_idEstado in (2,5)";

				if(isset($filtros['usuAdmin']) && $filtros['usuAdmin'] == "No"){
					// esto es en caso de no querer mostar los usuarios propios del sistema
					$preparate .= " AND su_idUsuario > 4 ";
				}
				
				$preparate .= " ORDER BY su_nombreUsuario";			
				$arrayDatos = array();
				$listaPdo = $this->traerResultado($preparate,$arrayDatos);
				$lista = $listaPdo['registros'];
				return  $lista;

			}
		

			public function listar($filtros = array()){
					
				$preparate = "SELECT su_idUsuario AS idRegistro, 
									su_nombreUsuario AS nombre, 
									su_mailUsuario AS mail,
									su_descripcionUsuario AS descripcion,
									su_motivoUsuario AS motivo,
									se_nombreEstado AS estado, 
									su_idEstado AS idEstado
								FROM sistema_usuarios 
								INNER JOIN sistema_estados ON se_idEstado = su_idEstado
								WHERE su_poder IN ('estandar','administrador')";

				$arrayDatos = array();

				if(isset($filtros['buscar']) && $filtros['buscar'] != ""){
					$preparate.= " AND (su_nombreUsuario LIKE ('%".$filtros['buscar']."%')";		
					$preparate.= " OR su_mailUsuario LIKE ('%".$filtros['buscar']."%'))";					
				}
				if(isset($filtros['estado']) && $filtros['estado'] != ""){
					$preparate.= " AND  su_idEstado = :estado ";
					$arrayDatos['estado'] = $filtros['estado'];
				}

				if(isset($filtros['order'])){
					$preparate.= " ORDER BY su_idUsuario ";					
				}
				if(isset($filtros['limite']) && $filtros['limite'] > 0 && isset($filtros['pagina']) && $filtros['pagina'] > 0 && ctype_digit(strval($filtros['pagina']))){

					$pagina = ($filtros['pagina'] - 1) * $filtros['limite']; 

					$preparate.= " LIMIT   ".$pagina.",".$filtros['limite'];

				}elseif(isset($filtros['limite']) && $filtros['limite'] > 0){

					$preparate.= " LIMIT 0,".$filtros['limite'];

				}
				$lista = $this->traerResultado($preparate,$arrayDatos);
				return $lista;	

			}

			public function totalLista($filtros = array()){
					
				$retorno = 0;
				$preparate = "SELECT count(su_idUsuario) AS totalRegistros
								FROM sistema_usuarios 
								WHERE su_poder IN ('estandar','administrador')";

				$arrayDatos = array();
				if(isset($filtros['buscar']) && $filtros['buscar'] != ""){
					$preparate.= " AND (su_nombreUsuario LIKE ('%".$filtros['buscar']."%')";		
					$preparate.= " OR su_mailUsuario LIKE ('%".$filtros['buscar']."%'))";					
				}
				if(isset($filtros['estado']) && $filtros['estado'] != ""){
					$preparate.= " AND  su_idEstado = :estado ";
					$arrayDatos['estado'] = $filtros['estado'];
				}
				if(isset($filtros['noEstadoIn']) && $filtros['noEstadoIn'] != ""){
					$preparate.= " AND su_idEstado NOT IN (".$filtros['noEstadoIn'].") ";
				}
				$preparate.= ";";			
				$lista = $this->traerResultado($preparate,$arrayDatos);
				$registro = $lista['registros'];
				if (isset($registro[0]) && $registro[0] > 0){
					$retorno = $registro[0]['totalRegistros'];
				}		
				return $retorno;	

			}



			public function listarHistorial($filtros = array()){
					

				$sql = "SELECT	sh_idHistorial AS idRegistro,
								ste_nombreTipoEdicion AS tipoEdicion,
								DATE_FORMAT(sh_fechaIngreso, '%d-%m-%Y %H:%i:%S') AS fecha,
								su_nombreUsuario AS usuarioEdito,
								sh_valorRegistro AS valor,
								'Ingresado' AS idEstado
							FROM sistema_historial
							INNER JOIN sistema_tipo_edicion ON ste_idTipoEdicion = sh_idTipoEdicion
							INNER JOIN sistema_usuarios ON su_idUsuario = sh_idUsuario
							WHERE sh_nombreTabla = 'sistema_usuarios' ";

				$arrayDatos = array();
				if(isset($filtros['idUsuario'])){
					$sql.= " AND sh_idRegistro = :idUsuario";
					$arrayDatos['idUsuario'] = $filtros['idUsuario'];
				}

				$lista = $this->traerResultado($sql,$arrayDatos);
				return $lista;	

			}

			public function listasLogin($filtros = array()){	
				$sql = "SELECT sl_idLogin  AS idRegistro,
								su_nombreUsuario AS campoUno,
								DATE_FORMAT(sl_fechaLogin, '%d-%m-%Y') AS campoDos,
								sl_horaLogin AS campoTres,
								sl_tipoLogin AS campoCuatro,
								se_nombreEstado AS campoCinco,
								sl_idEstado AS idEstado
							FROM sistema_login
							INNER JOIN sistema_usuarios ON su_idUsuario = sl_idUsuario
							INNER JOIN sistema_estados ON se_idEstado = sl_idEstado
							WHERE sl_idEstado = 2";

				$arrayDatos = array();
				if(isset($filtros['idUsuario'])){
					$sql.= " AND sh_idRegistro = :idUsuario";
					$arrayDatos['idUsuario'] = $filtros['idUsuario'];
				}

				$lista = $this->traerResultado($sql,$arrayDatos);
				return $lista;	

			}


			public function listas($consulta,$idUsuario,$limite){
			/*
			 * Este metodo se encarga de devolver una matriz para recorrer con un fetch_assoc()
			 * es mayormente usado para los listados y las tablas
			 * */
			switch ($consulta){
				case "tabla":
					$preparate = "SELECT su_idUsuario AS idRegistro, 
									su_nombreUsuario AS campoUno, 
									su_descripcionUsuario AS campoDos,
									su_motivoUsuario AS campoTres,
									se_nombreEstado AS campoCuatro, 
									su_idEstado AS idEstado
								FROM sistema_usuarios 
								INNER JOIN sistema_estados ON se_idEstado = su_idEstado
								WHERE su_poder IN ('estandar','administrador');";
					break;
				case "tablaHistorial":
					$preparate = "SELECT	sh_idHistorial AS idRegistro,
										ste_nombreTipoEdicion AS campoUno,
										DATE_FORMAT(sh_fechaIngreso, '%d-%m-%Y %H:%i:%S') AS campoDos,
										su_nombreUsuario AS campoTres,
										sh_valorRegistro AS campoCuatro,
										'Ingresado' AS idEstado
									FROM sistema_historial
									INNER JOIN sistema_tipo_edicion ON ste_idTipoEdicion = sh_idTipoEdicion
									INNER JOIN sistema_usuarios ON su_idUsuario = sh_idUsuario
									WHERE sh_nombreTabla = 'sistema_usuarios' 
									AND sh_idRegistro = :idUsuario";
					break;
				case "tablaAsociacionCategorias":	
					$preparate = "SELECT 	suac_idUsuarioAsociacionCategoria AS idRegistro,
									suc_nombreUsuarioCategoria AS campoUno, 
									su_nombreUsuario AS campoDos,
									suac_motivoAsociacion AS campoTres,
									se_nombreEstado AS campoCuatro, 
									suac_idEstado AS idEstado
								FROM sistema_usuarios_asociacion_categorias 
								INNER JOIN sistema_estados ON se_idEstado = suac_idEstado
								INNER JOIN sistema_usuarios ON su_idUsuario = suac_idUsuario
								INNER JOIN sistema_usuarios_categorias ON suc_idUsuarioCategoria = suac_idUsuarioCategoria
								WHERE suac_idUsuario = :idUsuario;";
					break;
				case "tablaPermisos":
					$preparate = "SELECT 	sup_idPermisoUsuario  AS idRegistro,
									sm_nombreModulo AS campoUno,
									sg_nombreGestion AS campoDos,
									sa_nombreAccion AS campoTres, 
									se_nombreEstado AS campoCuatro, 
									sup_idEstado AS idEstado	
								FROM sistema_usuarios_permisos 
								INNER JOIN sistema_usuarios ON su_idUsuario = sup_idUsuario
								INNER JOIN sistema_modulos ON sm_idModulo = sup_idModulo
								INNER JOIN sistema_gestiones ON sg_idGestion = sup_idGestion
								INNER JOIN sistema_acciones ON sa_idAccion = sup_idAccion
								INNER JOIN sistema_estados ON se_idEstado = sup_idEstado
								WHERE sup_idUsuario = :idUsuario";
					break;
				case "tablaLogin":
					$preparate = "SELECT sl_idLogin  AS idRegistro,
									su_nombreUsuario AS campoUno,
									DATE_FORMAT(sl_fechaLogin, '%d-%m-%Y') AS campoDos,
									sl_horaLogin AS campoTres,
									sl_tipoLogin AS campoCuatro,
									se_nombreEstado AS campoCinco,
									sl_idEstado AS idEstado
								FROM sistema_login
								INNER JOIN sistema_usuarios ON su_idUsuario = sl_idUsuario
								INNER JOIN sistema_estados ON se_idEstado = sl_idEstado
								WHERE sl_idEstado = 2";
					break;
				case "tablaTransacciones":
					$preparate = "SELECT	sut_idTransaccionUsuario as idRegistro,								
									sm_nombreModulo as campoUno,
									sg_nombreGestion as campoDos,
									sa_nombreAccion as campoTres,
									se_nombreEstado as campoCuatro,
									sut_idEstado as idEstado,
									sut_detalle as detalle
								FROM sistema_usuarios_transaccion
								INNER JOIN sistema_modulos ON sm_idModulo = sut_idModulo
								INNER JOIN sistema_gestiones ON sg_idGestion = sut_idGestion
								INNER JOIN sistema_acciones ON sa_idAccion = sut_idAccion
								INNER JOIN sistema_usuarios ON su_idUsuario = sut_idUsuario
								INNER JOIN sistema_estados ON se_idEstado = sut_idEstado
								WHERE sut_idUsuario = :idUsuario 
								ORDER BY idRegistro LIMIT 1000";
					break;					
				default:
					break;
			}
			$arrayDatos = array('idUsuario' => $idUsuario);
			$lista = $this->traerResultado($preparate,$arrayDatos);
			return $lista;			
		}

	
		
	}
?>		