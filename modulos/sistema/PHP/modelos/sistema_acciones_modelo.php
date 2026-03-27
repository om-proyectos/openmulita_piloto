<?php

	require_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

	class sistema_acciones_modelo extends sistema_sistema_modelo{

		//Id del modulo
		protected $idAccion;
		//Es el Nombre de el modulo
		protected $nombreAccion;
		// Es el parametro para realizar esa accion
		protected $parametro;
		// IDentificador del modulo que pertenece la accion
		protected $idModulo;
		// Identificador del gestion de la accion
		protected $idGestion;
		// Es la descripcion de la accion
		protected $descripcion;
		// Nombre del modulo que pertenece la accion
		protected $nombreModulo;
		// Nombre de la gestion de la accion
		protected $nombreGestion;
		
//*************************************************************************************************************************************************//
//***************************************************************/  CONSTRUCTOR  /*****************************************************************//
//*************************************************************************************************************************************************//
		
		public function constructor($accion,$idUsuario){
				
			$this->idAccion 	= $this->validarEntrada($accion,'idRegistro');
			$this->nombreAccion = $this->validarEntrada($accion,'nombre');
			$this->parametro 	= $this->validarEntrada($accion,'parametro');
			$this->idModulo 	= $this->validarEntrada($accion,'idModulo');
			$this->idGestion 	= $this->validarEntrada($accion,'idGestion');
			$this->descripcion 	= $this->validarEntrada($accion,'descripcion');
			
		}


//*************************************************************************************************************************************************//
//***********************************************************/  Cargamos datos   /*****************************************************************//
//*************************************************************************************************************************************************//
			
		public function cargarAccion($idAccion){	
			
			$ssql		= "SELECT * FROM sistema_acciones 
								INNER JOIN sistema_modulos ON sm_idModulo = sa_idModulo
								INNER JOIN sistema_gestiones ON sg_idGestion = sa_idGestion
								INNER JOIN sistema_estados ON se_idEstado = sa_idEstado
							WHERE sa_idAccion = :idAccion";			
			$arrayDatos = array('idAccion' => $idAccion);
			$listaPdo 	= $this->traerResultado($ssql,$arrayDatos);
			$lista 		= $listaPdo['registros'];
			foreach ( $lista as $resultado){
				
				$this->idAccion 	= $resultado['sa_idAccion'];
				$this->nombreAccion = $resultado['sa_nombreAccion'];
				$this->parametro 	= $resultado['sa_parametroAccion'];
				$this->idModulo 	= $resultado['sa_idModulo'];
				$this->nombreModulo	= $resultado['sm_nombreModulo'];
				$this->idGestion 	= $resultado['sa_idGestion'];
				$this->nombreGestion= $resultado['sg_nombreGestion'];
				$this->descripcion 	= $resultado['sa_descripcionAccion'];
				$this->idEstado 	= $resultado['sa_idEstado'];
				$this->nombreEstado = $resultado['se_nombreEstado'];
				
			}
			
		}
		
//*************************************************************************************************************************************************//
//***********************************************/  Devolvovemos los datos obtenidos  /************************************************************//
//*************************************************************************************************************************************************//

		public function obtenerIDAccion(){
			return $this->idAccion;
		}
		
		public function obtenerNombre(){
			return $this->nombreAccion;
		}
		
		public function obtenerParametro(){
			return $this->parametro;
		}
		
		public function obtenerIdModulo(){
			return $this->idModulo;
		}
		public function obtenerNombreModulo(){
			return $this->nombreModulo;
		}
		public function obtenerNombreGestion(){
			return $this->nombreGestion;
		}
		public function obtenerIdGestion(){
			return $this->idGestion;
		}
		public function obtenerDescripcion(){
			return $this->descripcion;
		}
		
	
//*************************************************************************************************************************************************//
//*********************************************************/  IDIOMAS  /***************************************************************************//
//*************************************************************************************************************************************************//
		
		public function listar($filtros = array()){
			/*
			 * Este metodo se encarga de devolver una matriz para recorrer con un fetch_assoc()
			 * es mayormente usado para los listados y las tablas
			 * */		
			$sql = "SELECT	sa_idAccion AS idRegistro,
									sa_nombreAccion AS nombre,
									sm_nombreModulo AS modulo,
									sg_nombreGestion AS gestion,
									sa_descripcionAccion AS descripcion,
									se_nombreEstado AS estado,
									sa_idEstado AS idEstado
							FROM sistema_acciones
							INNER JOIN sistema_modulos ON sm_idModulo = sa_idModulo
							INNER JOIN sistema_gestiones ON sg_idGestion = sa_idGestion
							INNER JOIN sistema_estados ON se_idEstado = sa_idEstado
								WHERE 1 = 1";

			$arrayDatos = array();
			if(isset($filtros['idModulo']) && !Empty($filtros['idModulo'])){
				$sql .= " AND sa_idModulo = :idModulo ";
				$arrayDatos['idModulo'] = $filtros['idModulo'];
			}
			if(isset($filtros['idGestion']) && !Empty($filtros['idGestion'])){
				$sql .= " AND sa_idGestion = :idGestion ";
				$arrayDatos['idGestion'] = $filtros['idGestion'];
			}


			$lista = $this->traerResultado($sql, $arrayDatos);
			return $lista;
		}



		
		public function listaSelect($filtros){
			/*
			 * Este metodo statico se encarga de imprimir en pantalla los campos de un select
			 * para que el usuario puede elegir una opcion.
			 * */
			$preparate = "SELECT	sa_idAccion AS idRegistro,
									sa_nombreAccion AS nombre
							FROM sistema_acciones
							WHERE sa_idAccion != 0 ";
			$arrayDatos = [];
			if(isset($filtros['idGestion'])){
				$preparate.= " AND sa_idGestion = :idGestion;";
				$arrayDatos['idGestion'] = $filtros['idGestion'];
			}
			if(isset($filtros['idModulo'])){
				$preparate.= " AND sa_idModulo = :idModulo;";
				$arrayDatos['idModulo'] = $filtros['idModulo'];
			}
			$listaPdo 	= $this->traerResultado($preparate,$arrayDatos);
			$lista 		= $listaPdo['registros'];
			return $lista;
		}
		
		public function obtenerTotalAcciones(){
			
			$preparate = "SELECT count(sa_idAccion) FROM sistema_acciones;";
			$arrayDatos = array();
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$respuesta = $listaPdo['registros'];
			$retorno = $respuesta[0][0];
			return $retorno;
		}



		//*************************************************************************************************************************************************//
		//**********************************************************/  Acciones  /*************************************************************************//
		//*************************************************************************************************************************************************//
				
		public function cambioEstado($idEstado){
			
			$idTipoEdicion = 3;
			$preparate = "SELECT fun_sistema_acciones_cambioEstado ( :idAccion, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno";
			$arrayDatos = array('idAccion'		=> $this->idAccion,
								'idEstado' 		=> $idEstado,
								'idTipoEdicion' => $idTipoEdicion,
								'motivo' 		=> $this->motivo,
								'sisUsuarios'	=> $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
				
		}
		
	}

	
?>