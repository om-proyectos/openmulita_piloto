<?php

	require_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

	class sistema_gestiones_modelo extends sistema_sistema_modelo{

		// Es el identificador de la gestion
		protected $idGestion;
		// Es el nombre de la gestion
		protected $nombreGestion;
		// Es el identificador de el modulo a la cual la gestion pertenece
		protected $idModulo;
		// Es el parametro de la gestion
		protected $parametro;				
		// Es la descripcion de la gestion
		protected $descripcion;					
		// Es el identificador en el estado que se encuentra
		protected $idEstado;				
		// Es el mitivo por el cual se realiza el cambio
		protected $motivo;
		// Es la variable de el usuario sistema
		protected $sisUsuarios;
		// Para el nombre del moduloAtributo que guarda el nombre del modulo
		protected $nombreModulo;

//*************************************************************************************************************************************************//
//***************************************************************/  CONSTRUCTOR  /*****************************************************************//
//*************************************************************************************************************************************************//

		public function constructor($gestion,$idUsuario){
				
			$this->idGestion 		= $this->validarEntrada($gestion,'idRegistro');
			$this->nombreGestion	= $this->validarEntrada($gestion,'nombre'); 
			$this->idModulo 		= $this->validarEntrada($gestion,'idModulo');
			$this->parametro 		= $this->validarEntrada($gestion,'parametro');
			$this->motivo 			= $this->validarEntrada($gestion,'motivo'); 
			$this->sisUsuarios 		= $idUsuario;
			$this->modelo 			= 'modelo_gestiones';
				
		}


//*************************************************************************************************************************************************//
//***********************************************************/  Cargamos datos   /*****************************************************************//
//*************************************************************************************************************************************************//
			
		public function cargarGestion($idGestion){
			/*
			 * Este metodo se encarga de cargar los datos de la clase para poderse manipular
			 */
			$preparate= "SELECT sg.*,sm.sm_nombreModulo,sm.sm_parametroModulo,se.se_nombreEstado 
							FROM sistema_gestiones sg
								INNER JOIN sistema_estados se on se.se_idEstado = sg.sg_idEstado
								INNER JOIN sistema_modulos sm on sm.sm_idModulo = sg.sg_idModulo
							WHERE sg.sg_idGestion = :idGestion";
			$arrayDatos = array('idGestion' => $idGestion);
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$lista = $listaPdo['registros'];
			foreach ( $lista as $resultado){
				$this->idGestion = $resultado['sg_idGestion'];
				$this->nombreGestion = $resultado['sg_nombreGestion'];
				$this->idModulo = $resultado['sg_idModulo'];
				$this->parametro = $resultado['sg_parametroGestion'];				
				$this->descripcion = $resultado['sg_descripcionGestion'];					
				$this->idEstado = $resultado['sg_idEstado'];				
				$this->motivo = $resultado['sg_motivoGestion'];				
				$this->nombreModulo = $resultado['sm_nombreModulo'];
				$this->nombreEstado = $resultado['se_nombreEstado'];
				$this->parametroModulo = $resultado['sm_parametroModulo'];
			}
		}
		
//*************************************************************************************************************************************************//
//***********************************************/  Devolvovemos los datos obtenidos  /************************************************************//
//*************************************************************************************************************************************************//

		public function obtenerIDGestion(){
			return $this->idGestion;
		}
		public function obtenerNombreGestion(){
			return $this->nombreGestion;
		}
		public function obtenerMotivo(){
			return $this->motivo;
		}
		public function obtenerIdEstado(){
			return $this->idEstado;
		}
		public function obtenerIdModulo(){
			return $this->idModulo;
		}
		public function obtenerParametro(){
			return $this->parametro;
		}
		public function obtenerDescripcion(){
			return $this->descripcion;
		}
		public function obtenerNombreModulo(){
			return $this->nombreModulo;
		}



//*************************************************************************************************************************************************//
//**********************************************************/  CONSULTAS  /************************************************************************//
//*************************************************************************************************************************************************//

		public function listar($filtros = array()){
			/*
			 * Este metodo se encarga de devolver una matriz para recorrer con un fetch_assoc()
			 * es mayormente usado para los listados y las tablas
			 * */
			$sql = "SELECT	sg_idGestion AS idRegistro,
							sg_nombreGestion AS nombre,
							sm_nombreModulo AS modulo,
							sg_descripcionGestion AS descripcion,
							se_nombreEstado AS estado,
							sg_idEstado AS idEstado
						FROM sistema_gestiones
						INNER JOIN sistema_estados ON se_idEstado = sg_idEstado
						INNER JOIN sistema_modulos ON sm_idModulo = sg_idModulo
						WHERE 1 = 1";	
			$arrayDatos = array();
			if(isset($filtros['idModulo']) && !Empty($filtros['idModulo'])){
				$sql .= " AND sg_idModulo = :idModulo ";
				$arrayDatos['idModulo'] = $filtros['idModulo'];
			}
			
			$lista = $this->traerResultado($sql,$arrayDatos);
			return $lista;

		}


		public function listaSelect($idModulo){
			/*
			 * Este metodo statico se encarga de imprimir en pantalla los campos de un select
			 * para que el usuario puede elegir una opcion.
			 * */
			$preparate = "SELECT	sg_idGestion AS idRegistro,
									sg_nombreGestion AS nombre
						FROM sistema_gestiones
						WHERE sg_idEstado = 2";

			$arrayDatos = array();
			if($idModulo != 0){
				$preparate.= " AND sg_idModulo = :idModulo;";
				$arrayDatos['idModulo'] = $idModulo;
			}
			
			$listaPdo 	= $this->traerResultado($preparate,$arrayDatos);
			$lista 		= $listaPdo['registros'];
			return $lista;
		}
		
	
		
		public function obtenerTotalGestiones(){
			
			$preparate = "SELECT count(sg_idGestion) FROM sistema_gestiones;";
			$arrayDatos = array('idSistema' => '');
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$respuesta = $listaPdo['registros'];
			$retorno = $respuesta[0][0];
			return $retorno;
		}



		public function listarHistoria(){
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
									WHERE sh_nombreTabla = 'sistema_gestiones' 
										AND sh_idRegistro = 1;";		
			$arrayDatos = array();
			$lista = $this->traerResultado($preparate,$arrayDatos);
			return $lista;

		}




//*************************************************************************************************************************************************//
//**********************************************************/  Acciones  /*************************************************************************//
//*************************************************************************************************************************************************//
		
		public function cambioEstado($idEstado){
			
			$idTipoEdicion = 3;
			$preparate = "SELECT fun_sistema_gestiones_cambioEstado ( :idGestion, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array('idGestion'		=> $this->idGestion,
								'idEstado' 		=> $idEstado,
								'idTipoEdicion' => $idTipoEdicion,
								'motivo' 		=> $this->motivo,
								'sisUsuarios'	=> $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
				
		}

//*************************************************************************************************************************************************//
//*********************************************************/  Idiomas  /***************************************************************************//
//*************************************************************************************************************************************************//



	}

	
?>