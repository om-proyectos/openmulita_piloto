<?php




$sqlConfiguracion = "
INSERT INTO sistema_modulos (sm_nombreModulo,sm_parametroModulo,sm_descripcionModulo,sm_idEstado,sm_fechaIngreso,sm_idUsuarioIngreso,sm_idTipoEdicion,sm_fechaEdicion,sm_idUsuarioEdito,sm_motivoModulo) values 
('Integraciones','integraciones','Es el donde se aplica la regla de negocio de cada cliente',2,now(), 1 ,1,now(),1,'nuevo');

SET @idModulo = (SELECT sm_idModulo FROM sistema_modulos ORDER BY sm_idModulo DESC LIMIT 1);

INSERT INTO sistema_gestiones (sg_nombreGestion,sg_idModulo,sg_parametroGestion,sg_descripcionGestion,sg_idEstado,sg_fechaIngreso,sg_idUsuarioIngreso,sg_idTipoEdicion,sg_fechaEdicion,sg_idUsuarioEdito,sg_motivoGestion) values
('Base',@idModulo,'base','Es una gestion de la integracion',2,now(),1,1,now(),1,'');

SET @idGestion = (SELECT sg_idGestion FROM sistema_gestiones ORDER BY sg_idGestion DESC LIMIT 1);

INSERT INTO sistema_acciones (sa_nombreAccion,sa_idModulo,sa_idGestion,sa_parametroAccion,sa_descripcionAccion,sa_idEstado,sa_fechaIngreso,sa_idUsuarioIngreso,sa_idTipoEdicion,sa_fechaEdicion,sa_idUsuarioEdito,sa_motivoAccion) VALUES
('Dashboard principal',@idModulo,@idGestion,'dashboard','Descripcion de la accion',2,now(),1,1,now(),1,''),
('Usuario Ficha',@idModulo,@idGestion,'usuarioFicha','Descripcion de la accion',2,now(),1,1,now(),1,''),
('Categorias Ficha',@idModulo,@idGestion,'categoriasFicha','Descripcion de la accion',2,now(),1,1,now(),1,''),
('Ingresar Usuarios',@idModulo,@idGestion,'usuariosIngresar','Descripcion de la accion',2,now(),1,1,now(),1,''),
('Modificar Usuarios',@idModulo,@idGestion,'usuariosModificar','Descripcion de la accion',2,now(),1,1,now(),1,''),
('Activar Usuarios',@idModulo,@idGestion,'usuariosActivar','Descripcion de la accion',2,now(),1,1,now(),1,''),
('Desactivar Usuarios',@idModulo,@idGestion,'usuariosDesactivar','Descripcion de la accion',2,now(),1,1,now(),1,''),
('Borrar Usuarios',@idModulo,@idGestion,'usuariosBorrar','Descripcion de la accion',2,now(),1,1,now(),1,''),
('Resetear Clave',@idModulo,@idGestion,'usuariosResetearClave','Descripcion de la accion',2,now(),1,1,now(),1,'');




";

echo("\n <br> *** Instalando Configuracion Sistema *** <br> \n");

// Ingresamos los funcion de la funciones usuarios validar los distintos permisos
executarQuerry($sqlConfiguracion);

echo("\n <br> *** Configuracion Sistema Instalados *** <br> \n");




?>