<?php

	require_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

	class sistema_modulos_modelo extends sistema_sistema_modelo{

		//Id del modulo
		protected $idModulo;
		//Es el Nombre de el modulo
		protected $nombre;
		// Es el parametro de el modulo
		protected $parametro;
		// Es la descripcion de el modulo
		protected $descripcion;
		// Es el estado que se encuentra el registros;
		protected $idEstado;
		//Es el motivo por el cual se modifica el registro
		protected $motivo;
		// Es la variable de sistema
		protected $sisUsuarios;

//*************************************************************************************************************************************************//
//***************************************************************/  CONSTRUCTOR  /*****************************************************************//
//*************************************************************************************************************************************************//
		
		
		public function constructor($modulo,$sisUsuario){
				
			$this->idModulo 	= $this->validarEntrada($modulo,'idRegistro');
			$this->nombre		= $this->validarEntrada($modulo,'nombre');
			$this->motivo 		= $this->validarEntrada($modulo,'motivo');
			$this->sisUsuarios 	= $sisUsuario;	
			$this->modelo 		= 'modelo_modulos';
			
		}


//*************************************************************************************************************************************************//
//***********************************************************/  Cargamos datos   /*****************************************************************//
//*************************************************************************************************************************************************//
			
		public function cargarModulos($idModulo){			
			/*
			 * Este metodo se encarga de cargar los datos de la clase para poderse manipular
			 * */
			$preparate = "SELECT sm_idModulo,sm_nombreModulo,sm_parametroModulo,sm_descripcionModulo,sm_idEstado,se_nombreEstado,sm_motivoModulo 
					FROM sistema_modulos 
					INNER JOIN sistema_estados ON se_idEstado = sm_idEstado
					WHERE sm_idModulo = :idModulo;";
			$arrayDatos = array('idModulo' => $idModulo);
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$lista = $listaPdo['registros'];
			foreach ( $lista as $resultado){
				$this->idModulo 	= $resultado['sm_idModulo'];
				$this->nombre 		= $resultado['sm_nombreModulo'];
				$this->parametro 	= $resultado['sm_parametroModulo'];
				$this->descripcion 	= $resultado['sm_descripcionModulo'];
				$this->idEstado 	= $resultado['sm_idEstado'];
				$this->nombreEstado = $resultado['se_nombreEstado'];
				$this->motivo 		= $resultado['sm_motivoModulo'];
			}
		}

		
//*************************************************************************************************************************************************//
//***********************************************/  Devolvovemos los datos obtenidos  /************************************************************//
//*************************************************************************************************************************************************//

		public function obtenerIDModulo(){
			return $this->idModulo;
		}
		public function obtenerNombreModulo(){
			return $this->nombre;
		}
		public function obtenerParametro(){
			return $this->parametro;
		}
		public function obtenerDescripcion(){
			return $this->descripcion;
		}		
		public function obtenerIdEstado(){
			return $this->idEstado;
		}		
		public function obtenerMotivo(){
			return $this->motivo;
		}




		
//*************************************************************************************************************************************************//
//**********************************************************/  Acciones  /*************************************************************************//
//*************************************************************************************************************************************************//
		
		
		public function cambioEstado($idEstado){
		
			$this->idTipoEdicion = 3;
			$this->idEstado = $idEstado;
			$preparate = "SELECT fun_sistema_modulos_cambioEstado( :idModulo, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array('idModulo' => $this->idModulo,
								'idEstado' => $this->idEstado,
								'idTipoEdicion' => $this->idTipoEdicion,
								'motivo' => $this->motivo,
								'sisUsuarios' => $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
				
		}
		
		public function listar($filtros = array()){
			/*
			 * Este metodo se encarga de devolver una matriz para recorrer con un fetch_assoc()
			 * es mayormente usado para los listados y las tablas  
			 * */			
			$preparate= "SELECT sm_idModulo AS idRegistro,
							sm_nombreModulo AS nombre,
							sm_descripcionModulo AS descripcion,
							sm_parametroModulo AS parametro,
							se_nombreEstado AS estado,
							sm_idEstado AS idEstado
						FROM sistema_modulos
						INNER JOIN sistema_estados ON se_idEstado = sm_idEstado;";
		
			$arrayDatos = array();
			$lista = $this->traerResultado($preparate,$arrayDatos);
			return $lista;

		}		



		public function listarHistoria($filtros = array()){
			/*
			 * Este metodo se encarga de devolver una matriz para recorrer con un fetch_assoc()
			 * es mayormente usado para los listados y las tablas  
			 * */			
			$preparate= "SELECT	sh_idHistorial AS idRegistro,
										ste_nombreTipoEdicion AS nombre,
										DATE_FORMAT(sh_fechaIngreso, '%d-%m-%Y %H:%i:%S') AS fecha,
										su_nombreUsuario AS usuario,
										sh_valorRegistro AS valores,
										'Ingresado' AS estado,
										'1' AS idEstado
									FROM sistema_historial
									INNER JOIN sistema_tipo_edicion ON ste_idTipoEdicion = sh_idTipoEdicion
									INNER JOIN sistema_usuarios ON su_idUsuario = sh_idUsuario
									WHERE sh_nombreTabla = 'sistema_modulos' 
										AND sh_idRegistro = 1;";		
			$arrayDatos = array();
			$lista = $this->traerResultado($preparate,$arrayDatos);
			return $lista;

		}	


		
		public function listaSelect(){
			/*
			 * Este metodo statico se encarga de imprimir en pantalla los campos de un select 
			 * para que el usuario puede elegir una opcion.
			 * */		
			$preparate = "SELECT	sm_idModulo AS idRegistro,
							sm_nombreModulo AS nombre
						FROM sistema_modulos
						WHERE sm_idEstado = 2";
			$arrayDatos = array();
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$lista = $listaPdo['registros'];
			return $lista;
		}
		
		
		public function obtenerTotalModulos(){
		
			$preparate = "SELECT count(sm_idModulo) FROM sistema_modulos;";
			$arrayDatos = array('idSistema' => '');
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$respuesta = $listaPdo['registros'];
			$retorno = $respuesta[0][0];
			return $retorno;
		}
		
//*************************************************************************************************************************************************//
//*********************************************************/  Idiomas  /***************************************************************************//
//*************************************************************************************************************************************************//
	
		



	}
	
?>