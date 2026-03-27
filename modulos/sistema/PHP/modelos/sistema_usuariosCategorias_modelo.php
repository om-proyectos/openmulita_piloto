<?php

	require_once("modulos/sistema/PHP/modelos/sistema_sistema_modelo.php");

	class sistema_usuariosCategorias_modelo extends sistema_sistema_modelo{

		//Id del modulo
		protected $idCategoria;
		//Es el Nombre de el modulo
		protected $nombre;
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
		
		public function constructor($usuarioCategoria = null ,$sisUsuario = null){
				
			$this->idCategoria 	= $this->validarEntrada($usuarioCategoria,'idRegistro');
			$this->nombre 		= $this->validarEntrada($usuarioCategoria,'nombre');
			$this->descripcion 	= $this->validarEntrada($usuarioCategoria,'descripcion');
			$this->motivo 		= $this->validarEntrada($usuarioCategoria,'motivo');
			$this->sisUsuarios 	= $sisUsuario;
			$this->modelo 		= "modelo_usuariosCategorias";
			
		}
		
	
//*************************************************************************************************************************************************//
//***********************************************************/  Cargamos datos   /*****************************************************************//
//*************************************************************************************************************************************************//
			
		public function cargar($idCategoria){
			
			$preparate = "SELECT	suc_idUsuarioCategoria, 
							suc_nombreUsuarioCategoria, 
							suc_descripcionUsuarioCategoria, 
							se_nombreEstado, 
							suc_idEstado, 
							suc_motivoUsuarioCategoria
						FROM sistema_usuarios_categorias 
						INNER JOIN sistema_estados ON se_idEstado = suc_idEstado
					WHERE suc_idUsuarioCategoria= :idCategoria ";			
			$arrayDatos = array('idCategoria' => $idCategoria);
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$lista = $listaPdo['registros'];
			foreach ( $lista as $resultado){
				$this->idCategoria = $resultado['suc_idUsuarioCategoria'];
				$this->nombre = $resultado['suc_nombreUsuarioCategoria'];
				$this->descripcion = $resultado['suc_descripcionUsuarioCategoria'];
				$this->nombreEstado = $resultado['se_nombreEstado'];
				$this->idEstado = $resultado['suc_idEstado'];
				$this->motivo = $resultado['suc_motivoUsuarioCategoria'];
			}			
		}		

		
//*************************************************************************************************************************************************//
//***********************************************/  Devolvovemos los datos obtenidos  /************************************************************//
//*************************************************************************************************************************************************//

		public function obtenerID(){
			return $this->idCategoria;
		}
		public function obtenerNombre(){
			return $this->nombre;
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
		
		public function ingresar(){
			
			/**
			 * Metodo para ingresar el usuario al sistema
			 * */
			
			// Primero valido si las claves son identica con la confirmacion
			$retorno = array();
			$this->idEstado = 1;
			$this->idTipoEdicion = 1;

			$preparate = "SELECT fun_sistema_usuarios_categorias_ingresar( :nombre, :descripcion, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno;";
			$arrayDatos = array('nombre' => $this->nombre,
					'descripcion' => $this->descripcion,
					'idEstado' => $this->idEstado,
					'idTipoEdicion' => $this->idTipoEdicion,
					'motivo' => $this->motivo,
					'sisUsuarios' => $this->sisUsuarios);
			
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
			
		}
		
		public function guardar(){
		
			$retorno = 0;
			$this->idTipoEdicion = 2;
			$preparate = "SELECT fun_sistema_usuarios_categorias_guardar(:idCategoria, :nombre, :descripcion, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno;";
			$arrayDatos = array(
					'idCategoria' 	=> $this->idCategoria,
					'nombre' 		=> $this->nombre,
					'descripcion' 	=> $this->descripcion,
					'idTipoEdicion' => $this->idTipoEdicion,
					'motivo' 		=> $this->motivo,
					'sisUsuarios' 	=> $this->sisUsuarios);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
				
		}
		
		public function cambioEstado($idEstado){
		  
			$retorno = 0;
			$this->idTipoEdicion = 3;
			$this->idEstado = $idEstado;
			$preparate = "SELECT fun_sistema_usuarios_categorias_cambioEstado( :idCategoria, :idEstado, :idTipoEdicion, :motivo, :sisUsuarios) AS funcion_retorno;";
			$arrayDatos = array(
					'idCategoria'	=> $this->idCategoria,
					'idEstado'		=> $this->idEstado,
					'idTipoEdicion' => $this->idTipoEdicion,
					'motivo' 		=> $this->motivo,
					'sisUsuarios'	=> $this->sisUsuarios
			);
			$retorno = $this->ejecutarFuncion($preparate,$arrayDatos);
			return $retorno;
			
		}


//*************************************************************************************************************************************************//
//**********************************************************/  Listas  /***************************************************************************//
//*************************************************************************************************************************************************//


		public function listaSelect(){
			
			$preparate = "SELECT	suc_idUsuarioCategoria AS idRegistro,
									suc_nombreUsuarioCategoria AS nombre 
							FROM sistema_usuarios_categorias  
							ORDER BY suc_nombreUsuarioCategoria";
			$arrayDatos = array();
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$lista = $listaPdo['registros'];
			return $lista;
		}
		
		
		public function listaSelectCategoria($idCategoria){
			/*
			 * Este metodo statico se encarga de imprimir en pantalla los campos de un select
			 * para que el usuario puede elegir una opcion.
			 * */		
			$preparate = "SELECT	suc_idUsuarioCategoria,
									suc_nombreUsuarioCategoria 
						FROM sistema_usuarios_categorias 
						ORDER BY suc_nombreUsuarioCategoria";
			$arrayDatos = array('idUsuario' => "");
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$lista = $listaPdo['registros'];
			return $lista;
		}


		public function listar($filtros = array()){
			/*
			 * Este metodo statico se encarga de imprimir en pantalla los campos de un select
			 * para que el usuario puede elegir una opcion.
			 * */		
			$preparate = "SELECT suc_idUsuarioCategoria AS idRegistro, 
									suc_nombreUsuarioCategoria AS nombreCategoria, 
									suc_descripcionUsuarioCategoria AS descripcionCategoria,
									suc_motivoUsuarioCategoria AS motivo,
									se_nombreEstado AS estado, 
									suc_idEstado as idEstado 
								FROM sistema_usuarios_categorias suc
								INNER JOIN sistema_estados se ON se_idEstado = suc_idEstado";

			$arrayDatos = array();
			if(isset($filtros['idUsuario'])){
				$sql.= " AND sh_idRegistro = :idUsuario";
				$arrayDatos['idUsuario'] = $filtros['idUsuario'];
			}
			$listaPdo 	= $this->traerResultado($preparate,$arrayDatos);
			return	$listaPdo;

		}



		public function listarHistorial($idCategoria){

			$preparate = "SELECT	sh_idHistorial AS idRegistro,
										ste_nombreTipoEdicion AS tipoEdicion,
										DATE_FORMAT(sh_fechaIngreso, '%d-%m-%Y %H:%i:%S') AS fecha,
										su_nombreUsuario AS usuario,
										sh_valorRegistro AS valores,
										'Ingresado' AS idEstado
									FROM sistema_historial
									INNER JOIN sistema_tipo_edicion ON ste_idTipoEdicion = sh_idTipoEdicion
									INNER JOIN sistema_usuarios ON su_idUsuario = sh_idUsuario
									WHERE sh_nombreTabla = 'sistema_usuarios_categorias' 
									AND sh_idRegistro = :idCategoria";
			$arrayDatos = array("idCategoria" => $idCategoria);
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);			
			return $listaPdo;

		}

		public function totalCategorias(){
			/*
			 * Trae la cantidad de intentos fallidos despues de la ultima entrada 
			 * exitosa al sistema
			 * */
			$preparate = "SELECT count(suc_idUsuarioCategoria) AS total FROM sistema_usuarios_categorias";
			$arrayDatos = array();
			$listaPdo = $this->traerResultado($preparate,$arrayDatos);
			$respuesta = $listaPdo['registros'];
			$retorno = $respuesta[0][0];
			return $retorno;
		}

//*************************************************************************************************************************************************//
//**********************************************************/  Idiomas  /**************************************************************************//
//*************************************************************************************************************************************************//



		
	}
?>