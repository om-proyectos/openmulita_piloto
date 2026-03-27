<?php

$sqlTriggers = array();


$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_modulos_ingresar;";
$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_modulos_actualizar;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_modulos_ingresar 
						AFTER INSERT ON sistema_modulos
						FOR EACH ROW BEGIN
							DECLARE maxId INT;	    
							DECLARE valorRegistro LONGTEXT;
							SET maxId = (SELECT MAX(sm_idModulo) FROM sistema_modulos);
							SET valorRegistro =	CONCAT(maxId,'|',NEW.sm_nombreModulo,'|',NEW.sm_parametroModulo,'|',NEW.sm_descripcionModulo,'|',NEW.sm_idEstado,'|',NEW.sm_fechaIngreso,'|',NEW.sm_idTipoEdicion,'|',NEW.sm_fechaEdicion,'|',NEW.sm_idUsuarioEdito,'|',NEW.sm_motivoModulo);
							INSERT INTO sistema_historial SET
								sh_nombreTabla		= 'sistema_modulos', 
								sh_idRegistro		= maxId, 
								sh_idTipoEdicion	= NEW.sm_idTipoEdicion, 									
								sh_fechaIngreso		= NEW.sm_fechaIngreso, 							
								sh_idUsuario		= NEW.sm_idUsuarioIngreso, 
								sh_valorRegistro	= valorRegistro;	
						END;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_modulos_actualizar 
						AFTER UPDATE ON sistema_modulos
						FOR EACH ROW BEGIN							
							DECLARE maxId INT;	    
							DECLARE valorRegistro LONGTEXT;
							SET maxId=(SELECT MAX(sm_idModulo) FROM sistema_modulos);
							SET valorRegistro =	CONCAT( NEW.sm_idModulo,'|',NEW.sm_nombreModulo,'|',NEW.sm_parametroModulo,'|',NEW.sm_descripcionModulo,'|',NEW.sm_idEstado,'|',NEW.sm_fechaIngreso,'|',NEW.sm_idTipoEdicion,'|',NEW.sm_fechaEdicion,'|',NEW.sm_idUsuarioEdito,'|',NEW.sm_motivoModulo);
							INSERT INTO sistema_historial SET
								sh_nombreTabla		= 'sistema_modulos', 
								sh_idRegistro		= NEW.sm_idModulo, 
								sh_idTipoEdicion	= NEW.sm_idTipoEdicion, 	
								sh_fechaIngreso		= NEW.sm_fechaEdicion, 							
								sh_idUsuario		= NEW.sm_idUsuarioEdito, 								
								sh_valorRegistro	= valorRegistro;				
						END;";


$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_gestiones_ingresar;";
$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_gestiones_actualizar;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_gestiones_ingresar AFTER INSERT ON sistema_gestiones
					FOR EACH ROW BEGIN
						DECLARE maxId INT;	    
						DECLARE valorRegistro LONGTEXT;
						SET maxId = (SELECT MAX(sg_idGestion) FROM sistema_gestiones);
						SET valorRegistro =	CONCAT(maxId,'|',NEW.sg_nombreGestion,'|',NEW.sg_idModulo,'|',NEW.sg_parametroGestion,'|',NEW.sg_descripcionGestion,'|',NEW.sg_idEstado,'|',NEW.sg_fechaIngreso,'|',NEW.sg_idTipoEdicion,'|',NEW.sg_fechaEdicion,'|',NEW.sg_idUsuarioEdito,'|',NEW.sg_motivoGestion);
						INSERT INTO sistema_historial SET
							sh_nombreTabla		= 'sistema_gestiones', 
							sh_idRegistro 		= maxId, 
							sh_idTipoEdicion	= NEW.sg_idTipoEdicion, 									
							sh_fechaIngreso		= NEW.sg_fechaIngreso, 							
							sh_idUsuario		= NEW.sg_idUsuarioIngreso, 
							sh_valorRegistro	= valorRegistro;		
					END;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_gestiones_actualizar AFTER UPDATE ON sistema_gestiones
					FOR EACH ROW BEGIN
						DECLARE valorRegistro LONGTEXT;
						SET valorRegistro =	CONCAT(NEW.sg_idGestion,'|',NEW.sg_nombreGestion,'|',NEW.sg_idModulo,'|',NEW.sg_parametroGestion,'|',NEW.sg_descripcionGestion,'|',NEW.sg_idEstado,'|',NEW.sg_fechaIngreso,'|',NEW.sg_idTipoEdicion,'|',NEW.sg_fechaEdicion,'|',NEW.sg_idUsuarioEdito,'|',NEW.sg_motivoGestion);
						INSERT INTO sistema_historial SET
							sh_nombreTabla 		= 'sistema_gestiones', 
							sh_idRegistro 		= NEW.sg_idGestion, 
							sh_idTipoEdicion	= NEW.sg_idTipoEdicion, 									
							sh_fechaIngreso 	= NEW.sg_fechaEdicion, 							
							sh_idUsuario 		= NEW.sg_idUsuarioEdito, 
							sh_valorRegistro 	= valorRegistro;	
					END; ";

$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_acciones_ingresar;";
$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_acciones_actualizar;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_acciones_ingresar AFTER INSERT ON sistema_acciones
					FOR EACH ROW BEGIN
						DECLARE maxId INT;	    
						DECLARE valorRegistro LONGTEXT;
						SET maxId = (SELECT MAX(sa_idAccion) FROM sistema_acciones);
						SET valorRegistro =	CONCAT(maxId,'|',NEW.sa_nombreAccion,'|',NEW.sa_idModulo,'|',NEW.sa_idGestion,'|',NEW.sa_parametroAccion,'|',NEW.sa_descripcionAccion,'|',NEW.sa_idEstado,'|',NEW.sa_fechaIngreso,'|',NEW.sa_idTipoEdicion,'|',NEW.sa_fechaEdicion,'|',NEW.sa_idUsuarioEdito,'|',NEW.sa_motivoAccion);
						INSERT INTO sistema_historial SET
							sh_nombreTabla		= 'sistema_acciones', 
							sh_idRegistro 		= maxId, 
							sh_idTipoEdicion	= NEW.sa_idTipoEdicion, 									
							sh_fechaIngreso		= NEW.sa_fechaIngreso, 							
							sh_idUsuario		= NEW.sa_idUsuarioIngreso, 
							sh_valorRegistro	= valorRegistro;		
					END;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_acciones_actualizar AFTER UPDATE ON sistema_acciones
					FOR EACH ROW BEGIN
						DECLARE valorRegistro LONGTEXT;
						SET valorRegistro =	CONCAT(NEW.sa_idAccion,'|',NEW.sa_nombreAccion,'|',NEW.sa_idModulo,'|',NEW.sa_idGestion,'|',NEW.sa_parametroAccion,'|',NEW.sa_descripcionAccion,'|',NEW.sa_idEstado,'|',NEW.sa_fechaIngreso,'|',NEW.sa_idTipoEdicion,'|',NEW.sa_fechaEdicion,'|',NEW.sa_idUsuarioEdito,'|',NEW.sa_motivoAccion);
						INSERT INTO sistema_historial SET
							sh_nombreTabla 		= 'sistema_acciones', 
							sh_idRegistro 		= NEW.sa_idGestion, 
							sh_idTipoEdicion	= NEW.sa_idTipoEdicion, 									
							sh_fechaIngreso 	= NEW.sa_fechaEdicion, 							
							sh_idUsuario 		= NEW.sa_idUsuarioEdito, 
							sh_valorRegistro 	= valorRegistro;	
					END; ";

$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_usuarios_ingresar;";
$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_usuarios_actualizar;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_usuarios_ingresar AFTER INSERT ON sistema_usuarios
					FOR EACH ROW BEGIN
						DECLARE maxId INT;	    
						DECLARE valorRegistro LONGTEXT;
						SET maxId = (SELECT MAX(su_idUsuario) FROM sistema_usuarios);
						SET valorRegistro =	CONCAT(maxId,'|',NEW.su_nombreUsuario,'|',NEW.su_mailUsuario,'|',NEW.su_imagenUsuario,'|',NEW.su_descripcionUsuario,'|',NEW.su_idEstado,'|',NEW.su_fechaIngreso,'|',NEW.su_idTipoEdicion,'|',NEW.su_fechaEdicion,'|',NEW.su_idUsuarioEdito,'|',NEW.su_motivoUsuario,'|',NEW.su_poder);
						INSERT INTO sistema_historial SET
							sh_nombreTabla = 'sistema_usuarios', 
							sh_idRegistro = maxId, 
							sh_idTipoEdicion =  NEW.su_idTipoEdicion, 									
							sh_fechaIngreso =  NEW.su_fechaIngreso, 							
							sh_idUsuario = NEW.su_idUsuarioIngreso, 
							sh_valorRegistro = valorRegistro;				
END;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_usuarios_actualizar AFTER UPDATE ON sistema_usuarios
					FOR EACH ROW BEGIN						
						DECLARE valorRegistro LONGTEXT;
						SET valorRegistro =	CONCAT(NEW.su_idUsuario,'|',NEW.su_nombreUsuario,'|',NEW.su_mailUsuario,'|',NEW.su_imagenUsuario,'|',NEW.su_descripcionUsuario,'|',NEW.su_idEstado,'|',NEW.su_fechaIngreso,'|',NEW.su_idTipoEdicion,'|',NEW.su_fechaEdicion,'|',NEW.su_idUsuarioEdito,'|',NEW.su_motivoUsuario,'|',NEW.su_poder);
						INSERT INTO sistema_historial SET
							sh_nombreTabla = 'sistema_usuarios', 
							sh_idRegistro = NEW.su_idUsuario, 
							sh_idTipoEdicion =  NEW.su_idTipoEdicion, 									
							sh_fechaIngreso =  NEW.su_fechaEdicion, 							
							sh_idUsuario = NEW.su_idUsuarioEdito, 
							sh_valorRegistro = valorRegistro;	
END;";


$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_usuarios_categoria_ingresar;";
$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_usuarios_categoria_actualizar;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_usuarios_categoria_ingresar AFTER INSERT ON sistema_usuarios_categorias
					FOR EACH ROW BEGIN
						DECLARE maxId INT;	    
						DECLARE valorRegistro LONGTEXT;
						SET maxId = (SELECT MAX(suc_idUsuarioCategoria) FROM sistema_usuarios_categorias WHERE suc_idUsuarioIngreso = NEW.suc_idUsuarioIngreso);
						SET valorRegistro =	CONCAT(maxId,'|',NEW.suc_nombreUsuarioCategoria,'|',NEW.suc_descripcionUsuarioCategoria,'|',NEW.suc_idEstado,'|',NEW.suc_fechaIngreso,'|',NEW.suc_idTipoEdicion,'|',NEW.suc_fechaEdicion,'|',NEW.suc_idUsuarioEdito,'|',NEW.suc_motivoUsuarioCategoria);
						INSERT INTO sistema_historial SET
							sh_nombreTabla = 'sistema_usuarios_categorias', 
							sh_idRegistro = maxId, 
							sh_idTipoEdicion =  NEW.suc_idTipoEdicion, 									
							sh_fechaIngreso =  NEW.suc_fechaIngreso, 							
							sh_idUsuario = NEW.suc_idUsuarioIngreso, 
							sh_valorRegistro = valorRegistro;	

END;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_usuarios_categoria_actualizar AFTER UPDATE ON sistema_usuarios_categorias
					FOR EACH ROW BEGIN
						DECLARE valorRegistro LONGTEXT;
						SET valorRegistro =	CONCAT(NEW.suc_idUsuarioCategoria,'|',NEW.suc_nombreUsuarioCategoria,'|',NEW.suc_descripcionUsuarioCategoria,NEW.suc_idEstado,'|',NEW.suc_fechaIngreso,'|',NEW.suc_idTipoEdicion,'|',NEW.suc_fechaEdicion,'|',NEW.suc_idUsuarioEdito,'|',NEW.suc_motivoUsuarioCategoria);
						INSERT INTO sistema_historial SET
							sh_nombreTabla = 'sistema_usuarios_categorias', 
							sh_idRegistro = NEW.suc_idUsuarioCategoria, 
							sh_idTipoEdicion =  NEW.suc_idTipoEdicion, 									
							sh_fechaIngreso =  NEW.suc_fechaEdicion, 							
							sh_idUsuario = NEW.suc_idUsuarioEdito, 
							sh_valorRegistro = valorRegistro;	
END;";



$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_usuarios_asociacion_categoria_ingresar;";
$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_usuarios_asociacion_categoria_actualizar;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_usuarios_asociacion_categoria_ingresar AFTER INSERT ON sistema_usuarios_asociacion_categorias
					FOR EACH ROW BEGIN
					DECLARE maxId INT;	    
					DECLARE valorRegistro LONGTEXT;
					SET maxId = (SELECT MAX(suac_idUsuarioAsociacionCategoria) FROM sistema_usuarios_asociacion_categorias WHERE suac_idUsuarioIngreso = NEW.suac_idUsuarioIngreso);
					SET valorRegistro =	CONCAT(maxId,'|',NEW.suac_idUsuario,'|',NEW.suac_idUsuarioCategoria,'|',NEW.suac_idEstado,'|',NEW.suac_fechaIngreso,'|',NEW.suac_idTipoEdicion,'|',NEW.suac_fechaEdicion,'|',NEW.suac_idUsuarioEdito,'|',NEW.suac_motivoAsociacion);
					INSERT INTO sistema_historial SET
						sh_nombreTabla = 'sistema_usuarios_asociacion_categorias', 
						sh_idRegistro = maxId, 
						sh_idTipoEdicion =  NEW.suac_idTipoEdicion, 									
						sh_fechaIngreso =  NEW.suac_fechaIngreso, 							
						sh_idUsuario = NEW.suac_idUsuarioIngreso, 
						sh_valorRegistro = valorRegistro;	
END;";
$sqlTriggers[] = "CREATE TRIGGER trg_sistema_usuarios_asociacion_categoria_actualizar AFTER UPDATE ON sistema_usuarios_asociacion_categorias
					FOR EACH ROW BEGIN
					DECLARE valorRegistro LONGTEXT;
					SET valorRegistro =	CONCAT(NEW.suac_idUsuarioAsociacionCategoria,'|',NEW.suac_idUsuario,'|',NEW.suac_idUsuarioCategoria,NEW.suac_idEstado,'|',NEW.suac_fechaIngreso,'|',NEW.suac_idTipoEdicion,'|',NEW.suac_fechaEdicion,'|',NEW.suac_idUsuarioEdito,'|',NEW.suac_motivoAsociacion);
					INSERT INTO sistema_historial SET
						sh_nombreTabla = 'sistema_usuarios_asociacion_categorias', 
						sh_idRegistro = NEW.suac_idUsuarioAsociacionCategoria, 
						sh_idTipoEdicion =  NEW.suac_idTipoEdicion, 									
						sh_fechaIngreso =  NEW.suac_fechaEdicion, 							
						sh_idUsuario = NEW.suac_idUsuarioEdito, 
						sh_valorRegistro = valorRegistro;	
END;";


$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_usuarios_permisos_ingresar;";
$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_usuarios_permisos_actualizar;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_usuarios_permisos_ingresar AFTER INSERT ON sistema_usuarios_permisos
					FOR EACH ROW BEGIN
					DECLARE maxId INT;	    
					DECLARE valorRegistro LONGTEXT;
					SET maxId = (SELECT MAX(sup_idPermisoUsuario) FROM sistema_usuarios_permisos WHERE sup_idUsuarioIngreso = NEW.sup_idUsuarioIngreso);
					SET valorRegistro =	CONCAT(maxId,'|',NEW.sup_idUsuario,'|',NEW.sup_idModulo,'|',NEW.sup_idGestion,'|',NEW.sup_idAccion,'|',NEW.sup_idEstado,'|',NEW.sup_fechaIngreso,'|',NEW.sup_idTipoEdicion,'|',NEW.sup_fechaEdicion,'|',NEW.sup_idUsuarioEdito,'|',NEW.sup_motivoPermisoUsuario);
					INSERT INTO sistema_historial SET
						sh_nombreTabla = 'sistema_usuarios_permisos', 
						sh_idRegistro = maxId, 
						sh_idTipoEdicion =  NEW.sup_idTipoEdicion, 									
						sh_fechaIngreso =  NEW.sup_fechaIngreso, 							
						sh_idUsuario = NEW.sup_idUsuarioIngreso, 
						sh_valorRegistro = valorRegistro;	
END;";
$sqlTriggers[] = "CREATE TRIGGER trg_sistema_usuarios_permisos_actualizar AFTER UPDATE ON sistema_usuarios_permisos
					FOR EACH ROW BEGIN
					DECLARE valorRegistro LONGTEXT;
					SET valorRegistro =	CONCAT(NEW.sup_idPermisoUsuario,'|',NEW.sup_idUsuario,'|',NEW.sup_idModulo,'|',NEW.sup_idGestion,'|',NEW.sup_idAccion,NEW.sup_idEstado,'|',NEW.sup_fechaIngreso,'|',NEW.sup_idTipoEdicion,'|',NEW.sup_fechaEdicion,'|',NEW.sup_idUsuarioEdito,'|',NEW.sup_motivoPermisoUsuario);
					INSERT INTO sistema_historial SET
						sh_nombreTabla = 'sistema_usuarios_permisos', 
						sh_idRegistro = NEW.sup_idPermisoUsuario, 
						sh_idTipoEdicion =  NEW.sup_idTipoEdicion, 									
						sh_fechaIngreso =  NEW.sup_fechaEdicion, 							
						sh_idUsuario = NEW.sup_idUsuarioEdito, 
						sh_valorRegistro = valorRegistro;	

END;";



$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_usuarios_categorias_permisos_ingresar;";
$sqlTriggers[] = "DROP TRIGGER IF EXISTS trg_sistema_usuarios_categorias_permisos_actualizar;";

$sqlTriggers[] = "CREATE TRIGGER trg_sistema_usuarios_categorias_permisos_ingresar AFTER INSERT ON sistema_usuarios_categorias_permisos
					FOR EACH ROW BEGIN
					DECLARE maxId INT;	    
					DECLARE valorRegistro LONGTEXT;
					SET maxId = (SELECT MAX(sucp_idPermisoCategoria) FROM sistema_usuarios_categorias_permisos WHERE sucp_idUsuarioIngreso = NEW.sucp_idUsuarioIngreso);
					SET valorRegistro =	CONCAT(maxId,'|',NEW.sucp_idUsuarioCategoria,'|',NEW.sucp_idModulo,'|',NEW.sucp_idGestion,'|',NEW.sucp_idAccion,'|',NEW.sucp_idEstado,'|',NEW.sucp_fechaIngreso,'|',NEW.sucp_idTipoEdicion,'|',NEW.sucp_fechaEdicion,'|',NEW.sucp_idUsuarioEdito,'|',NEW.sucp_motivoPermisoCategoria);
					INSERT INTO sistema_historial SET
						sh_nombreTabla = 'sistema_usuarios_categorias_permisos', 
						sh_idRegistro = maxId, 
						sh_idTipoEdicion =  NEW.sucp_idTipoEdicion, 									
						sh_fechaIngreso =  NEW.sucp_fechaIngreso, 							
						sh_idUsuario = NEW.sucp_idUsuarioIngreso, 
						sh_valorRegistro = valorRegistro;	

END;";
$sqlTriggers[] = "CREATE TRIGGER trg_sistema_usuarios_categorias_permisos_actualizar AFTER UPDATE ON sistema_usuarios_categorias_permisos
					FOR EACH ROW BEGIN
					DECLARE valorRegistro LONGTEXT;
					SET valorRegistro =	CONCAT(NEW.sucp_idPermisoCategoria,'|',NEW.sucp_idUsuarioCategoria,'|',NEW.sucp_idModulo,'|',NEW.sucp_idGestion,'|',NEW.sucp_idAccion,NEW.sucp_idEstado,'|',NEW.sucp_fechaIngreso,'|',NEW.sucp_idTipoEdicion,'|',NEW.sucp_fechaEdicion,'|',NEW.sucp_idUsuarioEdito,'|',NEW.sucp_motivoPermisoCategoria);
					INSERT INTO sistema_historial SET
						sh_nombreTabla = 'sistema_usuarios_categorias_permisos', 
						sh_idRegistro = NEW.sucp_idPermisoCategoria, 
						sh_idTipoEdicion =  NEW.sucp_idTipoEdicion, 									
						sh_fechaIngreso =  NEW.sucp_fechaEdicion, 							
						sh_idUsuario = NEW.sucp_idUsuarioEdito, 
						sh_valorRegistro = valorRegistro;	
END;";

echo("\n <br> *** Instalando Triggers Sistema*** ");

foreach($sqlTriggers as $trigger){
	executarQuerry($trigger);
}

echo("\n <br> *** Trigger Sistema Instalados *** <br> \n");




?>