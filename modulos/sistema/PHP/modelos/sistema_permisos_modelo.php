<?php

	require_once("modulos/sistema/PHP/modelos/sistema_acciones_modelo.php");

	class sistema_permisos_modelo extends sistema_acciones_modelo{
		
		//Id identificador de la asociacion de las empresa con un local
		protected $id;
		//Es el identificado de el usaurio que se le van a dar permisos
		protected $idUsuario;
		// Es el identificador de la categoria
		protected $idCategoria;
		//Indetificar de el modulo
		protected $idModulo;
		// Identificador de la gestion
		protected $idGestion;
		//Identificador de el registro que el usuario va a tener privilegio
		protected $idPermiso;
		// ES el id de el estado que se encuetra
		protected $idEstado;
		// Motivo de la modificacion
		protected $motivo;
		
//*************************************************************************************************************************************************//
//***************************************************************/  CONSTRUCTOR  /*****************************************************************//
//*************************************************************************************************************************************************//
		
		public function constructor($permiso,$idUsuario){
			
			$this->id 			= $this->validarEntrada($permiso,'idRegistro');
			$this->idUsuario 	= $this->validarEntrada($permiso,'idUsuario');
			$this->idCategoria 	= $this->validarEntrada($permiso,'idCategoria');
			$this->idModulo 	= $this->validarEntrada($permiso,'idModulo');
			$this->idGestion 	= $this->validarEntrada($permiso,'idGestion');
			$this->idPermiso 	= $this->validarEntrada($permiso,'idPermiso');
			$this->idEstado 	= $this->validarEntrada($permiso,'idEstado');
			$this->motivo 		= $this->validarEntrada($permiso,'motivo');
			$this->sisUsuarios 	= $idUsuario;
			$this->modelo 		= "modelo_usuariosPermisos";			
							
		}
				
//*************************************************************************************************************************************************//
//***********************************************/  Devolvovemos los datos obtenidos  /************************************************************//
//*************************************************************************************************************************************************//

		public function obtenerID(){
			return $this->id;
		}
		public function obtenerIdUsuario(){
			return $this->idUsuario;
		}
		public function obtenerIdCategoria(){
			return $this->idCategoria;
		}
		
		public function obtenerIdGestion(){
			return $this->idGestion;
		}
		public function obtenerIdPermiso(){
			return $this->idPermiso;
		}	
		public function obtenerIdEstado(){
			return $this->idEstado;
		}
		public function obtenerMotivo(){
			return $this->motivo;
		}
		
//*************************************************************************************************************************************************//
//***********************************************************/  Cargamos datos   /*****************************************************************//
//*************************************************************************************************************************************************//
			
		public function cargarUsuario($idPermiso){
			/**
			 * Este metodo se va a encargar de cargar los datos para el registro
			 * ya almacenado en la base de datos 
			 */

		}		
	
//*************************************************************************************************************************************************//
//**********************************************************/  Acciones  /*************************************************************************//
//*************************************************************************************************************************************************//

		public function ingresarPermisoUsuario(){
			
			$retorno = 0;
			$this->idEstado = 2;
			$idTipoEdicion = 1;
			
			$preparate = "SELECT fun_sistema_usuarios_permisos_ingresar(:idUsuario, :idModulo, :idGestion, :idPermiso, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno;";
			$arrayDatos = array('idUsuario' => $this->idUsuario,
								'idModulo' => $this->idModulo,
								'idGestion' => $this->idGestion,
								'idPermiso' => $this->idPermiso,
								'idEstado' => $this->idEstado,
								'idTipoEdicion' => $idTipoEdicion,
								'motivo' => $this->motivo,
								'sisUsuarios' => $this->sisUsuarios);			
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
			
		}
		
		public function ingresarPermisoCategoria(){
			
			$retorno = 0;
			$this->idEstado = 2;
			$idTipoEdicion = 1;
			$preparate = "SELECT fun_sistema_usuarios_categorias_permisos_ingresar(:idCategoria, :idModulo, :idGestion, :idPermiso, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno;";
			$arrayDatos = array(
							'idCategoria' 	=> $this->idCategoria,
							'idModulo' 		=> $this->idModulo,
							'idGestion' 	=> $this->idGestion,
							'idPermiso' 	=> $this->idPermiso,
							'idEstado' 		=> $this->idEstado,
							'idTipoEdicion' => $idTipoEdicion,
							'motivo' 		=> $this->motivo,
							'sisUsuarios' 	=> $this->sisUsuarios);

			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
			
		}


		public function cambioEstadoUsuario($estado){
	
			$retorno = 0;
			$idTipoEdicion = 3;
			$preparate = "SELECT fun_sistema_usuarios_permisos_cambioEstado(:idRegistro, :estado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno;";
			$arrayDatos = array("idRegistro" => $this->id,
					"estado" => $estado,
					"idTipoEdicion" => $idTipoEdicion,
					"motivo" => $this->motivo,
					"sisUsuarios" => $this->sisUsuarios
			);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
			
		}
		
		public function cambioEstadoCategoria($estado){
			
			$retorno = 0;
			$idTipoEdicion = 3;
			$preparate = "SELECT fun_sistema_usuarios_categorias_permisos_cambioEstado( :idRegistro, :estado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno;";
			$arrayDatos = array("idRegistro" => $this->id,
					"estado" => $estado,
					"idTipoEdicion" => $idTipoEdicion,
					"motivo" => $this->motivo,
					"sisUsuarios" => $this->sisUsuarios
			);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
			
		}

//*************************************************************************************************************************************************//
//******************************************************/  Validar el Registro  /******************************************************************//
//*************************************************************************************************************************************************//

		public function validarPermisoUsuario($idUsuario,$modulo,$gestion,$accion){
			
			$this->sisUsuarios = $idUsuario;
			$preparate = "SELECT fun_sistema_permisos_verificar( :idUsuario, :modulo, :gestion, :accion) AS funcion_retorno;";
			$arrayDatos = array("idUsuario" => $idUsuario,
								"modulo" => $modulo,
								"gestion" => $gestion,
								"accion" => $accion);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			//$retorno = "1000";
			return $retorno;
		
		}
		

//*************************************************************************************************************************************************//
//******************************************************/  Validar el Registro  /******************************************************************//
//*************************************************************************************************************************************************//

		public function listar($filtros = array()){
			
			$sql = "SELECT 	sup_idPermisoUsuario  AS idRegistro,
							su_nombreUsuario AS nombreUsuario,
							sm_nombreModulo AS modulo,
							sg_nombreGestion AS gestion,
							sa_nombreAccion AS accion, 
							se_nombreEstado AS estado, 
							sup_idEstado AS idEstado	
						FROM sistema_usuarios_permisos 
						INNER JOIN sistema_usuarios ON su_idUsuario = sup_idUsuario
						INNER JOIN sistema_modulos ON sm_idModulo = sup_idModulo
						INNER JOIN sistema_gestiones ON sg_idGestion = sup_idGestion
						INNER JOIN sistema_acciones ON sa_idAccion = sup_idAccion
						INNER JOIN sistema_estados ON se_idEstado = sup_idEstado
						WHERE 1 = 1";

			$arrayDatos = array();
			if(isset($filtros['idUsuario']) && !Empty($filtros['idUsuario'])){
				$sql .= " AND sup_idUsuario = :idUsuario ";
				$arrayDatos['idUsuario'] = $filtros['idUsuario'];
			}
			if(isset($filtros['idCategoria']) && !Empty($filtros['idCategoria'])){
				$sql .= " AND sup_idCategoria = :idCategoria ";
				$arrayDatos['idCategoria'] = $filtros['idCategoria'];
			}
			$lista = $this->traerResultado($sql,$arrayDatos);
			return $lista;		
		
		}


		public function listarCategorias($filtros = array()){
			
			$sql = " SELECT sucp_idPermisoCategoria AS idRegistro,
							suc_nombreUsuarioCategoria AS nombreCategoria,
							sm_nombreModulo AS modulo,
							sg_nombreGestion AS gestion,
							sa_nombreAccion AS accion,
							se_nombreEstado AS estado,
							sucp_idEstado AS idEstado
						FROM sistema_usuarios_categorias_permisos
						INNER JOIN sistema_usuarios_categorias ON suc_idUsuarioCategoria = sucp_idUsuarioCategoria
						INNER JOIN sistema_estados ON se_idEstado = sucp_idEstado
						INNER JOIN sistema_modulos ON sm_idModulo = sucp_idModulo
						INNER JOIN sistema_gestiones ON sg_idGestion = sucp_idGestion
						INNER JOIN sistema_acciones ON sa_idAccion = sucp_idAccion
						WHERE 1 = 1";
			$arrayDatos = array();		
			if(isset($filtros['idCategoria']) && !Empty($filtros['idCategoria'])){
				$sql .= " AND sucp_idUsuarioCategoria = :idCategoria ";
				$arrayDatos['idCategoria'] = $filtros['idCategoria'];
			}
			$lista = $this->traerResultado($sql,$arrayDatos);
			return $lista;		
		
		}

		public function totalCategorias(){
			/*
			 * Trae la cantidad de intentos fallidos despues de la ultima entrada 
			 * exitosa al sistema
			 * */
			$preparate = "SELECT count(sucp_idPermisoCategoria) AS total FROM sistema_usuarios_categorias_permisos";
			$arrayDatos = array();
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