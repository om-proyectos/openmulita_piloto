<?php




$sqlConfiguracion = "


INSERT INTO sistema_codigos_respuestas VALUES
(1000,'Transaccion Exitosa','exitosa','Es Cuando las transacciones son exitosas, se puedo realizar la acci&#243;n','positivo'),
(1001,'Transaccion Fallida','falliida','Es cuando una transacci&#243;n falla','negativo'),
(1002,'Falta Permiso','permisos','No tiene permiso para realizar la acci&#243;n','negativo'),
(1003,'Registro Duplicado','duplicado','Es cuando se intenta ingresar un registro que ya ingresado','negativo'),
(1004,'Clave Incorrecta','clave','Es cuando la clave de confirmar la acci&#243;n es err&#243;nea','negativo'),
(1005,'Foto subida correctamente','fotoExitosa','Es cuando se sube la foto correctamente','positivo'),
(1006,'No hay foto','fotoNo','Es cuando se sube intenta subir una foto sin imagen','negativo'),
(1007,'Error en subir la foto','fotoError','Es se produce un error al subir la foto','negativo'),
(1008,'Error Clave','errorClave','Error en la validaci&#243;n de la contrase&#241;a','negativo'),
(1009,'Error en la transacci&#243;n','errorTransaccion','Es el error de da cuando se duplica el c&#243;digo transaccional','negativo'),
(3001,'Duplicado en contacto','duplicadoContacto','Este error se da cuando se intenta ingresar el mismo contacto a dos registros diferentes','negativo');
		
INSERT INTO sistema_estados VALUES
(1,'Ingresado','Es estado que reci&#233;n se ingresa el registro'),
(2,'Activado','Es el estado que el registro esta en funcionamiento'),
(3,'Desactivado','Es el estado que el registro esta esta moment&#225;neamente fuera de servicio'),
(4,'Borrado','Es el estado que no esta accesible'),
(5,'Reactivado','Es el estado que se vuelve a poner en funcionamiento despu&#233;s de ser borrado'),
(6,'Cancelado','Es el estado que se corta un proceso'),
(7,'Confirmado','Es el esta donde se verifica que el registro es el indicado'),
(8,'Aceptado','Es el estado donde se rechaza la petici&#243;n'),
(9,'Rechazado','Es el estado donde se rechaza la petici&#243;n'),
(10,'Liberado','Es el estado que se libero un registro'),
(11,'Iniciado','Es estado cuando un proceso se inicio'),
(12,'Procesando','Es el estado que cuando un registro se esta procesado'),
(13,'Completado','Es cuando un proceso se completa'),
(14,'Finalizado','Es cuando un proceso Finaliza'),
(15,'No Pago','Es el estado que no pago de la factura'),
(16,'Pagado','Es el estado que el registro quedo pago'),
(17,'Cancelado','Es el estado que fue cancelado el registro'),
(18,'Vencido','Es el estado que se vencen los registros'),
(19,'Anulado','Es el estado que se anulan los registros'),
(20,'Fallido','Es el estado que fallo los ingreso a la base posteriores'),
(21,'Terminado','Es el estado que termina un proceso'),
(22,'Respondido','Es el estado que marca que se realizo una respuesta'),
(23,'Reagendado','Es el estado cuando un registro se le modifica la fecha'),
(24,'Realizado','Es se termina de realizar un proceso');

INSERT INTO sistema_tipo_edicion VALUES
(1,'Alta','Es cuando se realiza el ingreso de un registro'),
(2,'Actualizacion de Datos','Es cuando se realiza una modificaci&#243;n en los datos de los registros'),
(3,'Cambio Estado','Es cuando un registro solo cambia de estado'),
(4,'Cambio Clave','Es es cuando el usuario cambia la clave a través de el perfil'),
(5,'Automatica','Es cuando se realiza a través de un proceso automatizado'),
(6,'Reseteo Clave','Es cuando el administrador le asigna una clave predetermina al usuario');

INSERT INTO sistema_usuarios  VALUES
(1,'mulitaAdmin','mulAdmin@mulita.com' ,'wA5db69fc039dcbd2962cb4d28f5891aae193xkM', 'avatar5', 'Es el Usuario Principal', 2, now(), 1, 1,now(), 1, 'Pre Carga','administrador'),
(2,'mulitaDesa','damisintesis109@gmail.com' ,'wA5db69fc039dcbd2962cb4d28f5891aae193xkM', 'avatar5', 'Es el Usuario Desarrolador', 2, now(), 1, 1,now(), 1, 'Pre Carga','desarrollador'),
(3,'mulitaExterno','usuarioExterno@uruerp.com' ,'wA5db69fc039dcbd2962cb4d28f5891aae193xkM', 'avatar1', 'Es el Usuario usado en caso que la transaccion haya sido de afuera', 2, now(), 1, 1,now(), 1, 'Pre Carga','estandar'),
(4,'admin','admin@mulita.com' ,'wA5db69fc039dcbd2962cb4d28f5891aae193xkM', 'avatar5', 'Usuario Inicial', 2, now(), 1, 1, now(), 1, 'Pre Carga','administrador');


INSERT INTO sistema_modulos (sm_nombreModulo,sm_parametroModulo,sm_descripcionModulo,sm_idEstado,sm_fechaIngreso,sm_idUsuarioIngreso,sm_idTipoEdicion,sm_fechaEdicion,sm_idUsuarioEdito,sm_motivoModulo) values 
('Sistema','sistema','Es el modulo principal del sistema',2,now(), 1 ,1,now(),1,'nuevo');

SET @idModulo = (SELECT sm_idModulo FROM sistema_modulos WHERE sm_parametroModulo = 'sistema' ORDER BY sm_idModulo DESC LIMIT 1);

INSERT INTO sistema_gestiones (sg_nombreGestion,sg_idModulo,sg_parametroGestion,sg_descripcionGestion,sg_idEstado,sg_fechaIngreso,sg_idUsuarioIngreso,sg_idTipoEdicion,sg_fechaEdicion,sg_idUsuarioEdito,sg_motivoGestion) values
('Sistema',@idModulo,'sistema','Es la gestión que gestiona lo mas general de el sistema',2,now(),1,1,now(),1,'');

SET @idGestion = (SELECT sg_idGestion FROM sistema_gestiones ORDER BY sg_idGestion DESC LIMIT 1);

INSERT INTO sistema_acciones (sa_nombreAccion,sa_idModulo,sa_idGestion,sa_parametroAccion,sa_descripcionAccion,sa_idEstado,sa_fechaIngreso,sa_idUsuarioIngreso,sa_idTipoEdicion,sa_fechaEdicion,sa_idUsuarioEdito,sa_motivoAccion) VALUES
('Listar M&#243;dulos',@idModulo,@idGestion,'modulosListar','Esta acci&#243;n te permite listar los m&#243;dulos que est&#225;n en el sistema',2,now(),1,1,now(),1,''),
('Ficha del M&#243;dulos',@idModulo,@idGestion,'moduloFicha','Esta acci&#243;n te permite acceder la ficha en el modulo',2,now(),1,1,now(),1,''),
('Ficha Historial del M&#243;dulos',@idModulo,@idGestion,'moduloFichaHistorial','Esta acci&#243;n te permite acceder la ficha historial en el modulo',2,now(),1,1,now(),1,''),
('Activar M&#243;dulos',@idModulo,@idGestion,'moduloActivar','Esta acci&#243;n te permite Activar los distintos m&#243;dulos',2,now(),1,1,now(),1,''),
('Desactivar M&#243;dulos',@idModulo,@idGestion,'moduloDesactivar','Esta acci&#243;n te permite desactivar los distintos m&#243;dulos',2,now(),1,1,now(),1,''),
('Listar Gestiones',@idModulo,@idGestion,'gestionesListar','Esta acci&#243;n te permite listar las gestiones de el sistema',2,now(),1,1,now(),1,''),
('Ficha Gestiones',@idModulo,@idGestion,'gestionFicha','Esta acción te permite acceder a la ficha de la gesti&#243;n',2,now(),2,1,now(),1,''),
('Ficha historial de la Gestion',@idModulo,@idGestion,'gestionFichaHistorial','Esta acci&#243;n te permite ver el historial de la gesti&#243;n',2,now(),1,1,now(),1,''),
('Activa Gestiones',@idModulo,@idGestion,'gestionActivar','Esta acci&#243;n te permite activar la gesti&#243;n',2,now(),1,1,now(),1,''),
('Desactivar Gestiones',@idModulo,@idGestion,'gestionDesactivar','Esta acci&#243;n te permite desactivar la gesti&#243;n',2,now(),1,1,now(),1,''),
('Acciones Listar',@idModulo,@idGestion,'accionesListar','Esta acci&#243;n te permite Listar las acciones',1,now(),2,1,now(),1,''),
('Ficha Acciones',@idModulo,@idGestion,'accionFicha','Esta acción te permite acceder a la ficha de la acci&#243;n',2,now(),1,1,now(),1,''),
('Ficha historial de la Acciones',@idModulo,@idGestion,'accionFichaHistorial','Esta acci&#243;n te permite ver el historial de la acci&#243;n',2,now(),1,1,now(),1,''),
('Activa Acciones',@idModulo,@idGestion,'accionActivar','Esta acci&#243;n te permite activar la acci&#243;n',2,now(),1,1,now(),1,''),
('Desactivar Acciones',@idModulo,@idGestion,'accionDesactivar','Esta acci&#243;n te permite desactivar la acci&#243;n',2,now(),1,1,now(),1,'');

INSERT INTO  sistema_gestiones (sg_nombreGestion,sg_idModulo,sg_parametroGestion,sg_descripcionGestion,sg_idEstado,sg_fechaIngreso,sg_idUsuarioIngreso,sg_idTipoEdicion,sg_fechaEdicion,sg_idUsuarioEdito,sg_motivoGestion) values
('Usuario',@idModulo,'usuarios','Es la gesti&#243;n que controla los usuarios de el sistema',2,now(),1,1,now(),1,'');

SET @idGestion = (SELECT sg_idGestion FROM sistema_gestiones WHERE sg_idModulo = @idModulo AND sg_parametroGestion = 'usuarios' ORDER BY sg_idGestion DESC LIMIT 1);

INSERT INTO  sistema_acciones (sa_nombreAccion,sa_idModulo,sa_idGestion,sa_parametroAccion,sa_descripcionAccion,sa_idEstado,sa_fechaIngreso,sa_idUsuarioIngreso,sa_idTipoEdicion,sa_fechaEdicion,sa_idUsuarioEdito,sa_motivoAccion) VALUES
('Listado Usuarios',@idModulo,@idGestion,'usuariosListar','Esta acci&#243;n te permite listar los usuarios',2,now(),1,1,now(),1,''),
('Ficha Usuario',@idModulo,@idGestion,'usuarioFicha','Esta acci&#243;n te permite ver la ficha de los usuarios',2,now(),1,1,now(),1,''),
('Ingresar Usuarios',@idModulo,@idGestion,'usuariosIngresar','Esta acci&#243;n te permite el ingreso Usuario',2,now(),1,1,now(),1,''),
('Modificar Usuario',@idModulo,@idGestion,'usuariosModificar','Esta acci&#243;n te permite Acceder al formulario de modificar',2,now(),1,1,now(),1,''),
('Listado Historial Usuarios ',@idModulo,@idGestion,'usuarioListaHistorial','Esta acci&#243;n te permite listar el historial de los usuarios',2,now(),1,1,now(),1,''),
('Ficha Historial Usuario',@idModulo,@idGestion,'usuarioFichaHistorial','Esta acci&#243;n te permite ver la ficha de los usuarios',2,now(),1,1,now(),1,''),
('Activar Usuario',@idModulo,@idGestion,'usuariosActivar','Esta acci&#243;n te permite activar el usuario',2,now(),1,1,now(),1,''),
('Desactivar Usuario',@idModulo,@idGestion,'usuariosDesactivar','Esta acci&#243;n te permite desactivar el usuario',2,now(),1,1,now(),1,''),
('Borrar Usuario',@idModulo,@idGestion,'usuariosBorrar','Esta acci&#243;n te permite borrar el usuario',2,now(),1,1,now(),1,''),
('Reactivar Usuario',@idModulo,@idGestion,'usuariosReactivar','Esta acci&#243;n te permite Reactivar el usuario',2,now(),1,1,now(),1,''),
('Resetear Clave',@idModulo,@idGestion,'usuariosResetearClave','Esta acci&#243;n te permite restablecer la clave de los usuario',2,now(),1,1,now(),1,''),
('Activar varios Usuario',@idModulo,@idGestion,'usuariosActivarVarios','Esta acci&#243;n te permite activar varios usuario a la vez',2,now(),1,1,now(),1,''),
('Desactivar varios Usuario',@idModulo,@idGestion,'usuariosDesactivarVarios','Esta acci&#243;n te permite desactivar varios usuario a la vez',2,now(),1,1,now(),1,''),
('Listado Categor&#237;a Usuarios',@idModulo,@idGestion,'asociacionCategoriaListar','Esta acci&#243;n te permite listar la asociaci&#243;n de la categor&#237;as de los usuarios',2,now(),1,1,now(),1,''),
('Usuario Categor&#237;a Ingresar',@idModulo,@idGestion,'asociacionCategoriaIngresar','Esta acci&#243;n te permite ingresar la asociaci&#243;n de la categor&#237;as de los usuarios',2,now(),1,1,now(),1,''),
('Activar Categor&#237;a Usuarios',@idModulo,@idGestion,'asociacionCategoriaActivar','Esta acción te permite Activar la asociación de la categoría usuarios',2,now(),1,1,now(),1,''),
('Desactivar Categor&#237;a Usuarios',@idModulo,@idGestion,'asociacionCategoriaDesactivar','Esta acción te permite Desactivar la asociación de la categoría usuarios',2,now(),1,1,now(),1,''),
('Ingresar Permisos Usuario',@idModulo,@idGestion,'permisosIngresar','Esta acci&#243;n te permite ingresar permisos a los usuarios',2,now(),1,1,now(),1,''),
('Desactivar Permisos Usuarios',@idModulo,@idGestion,'permisosDesactivar','Esta acci&#243;n te permite Activar los permisos a los usuarios',2,now(),1,1,now(),1,''),
('Activar Permisos Usuarios',@idModulo,@idGestion,'permisosActivar','Esta acci&#243;n te permite Desactivar los permisos a los usuarios',2,now(),1,1,now(),1,''),
('Ingresa marca de login',@idModulo,@idGestion,'usuarioLoginIngresar','Esta acci&#243;n te permite ingresar las marcas del login',2,now(),1,1,now(),1,''),
('Lista marcas de login',@idModulo,@idGestion,'usuariosLoginListar','Esta acci&#243;n te permite listar las marcas de login',2,now(),1,1,now(),1,''),
('Modifica marca Login',@idModulo,@idGestion,'usuarioLoginModificar','Esta acci&#243;n te permite modificar las marcas de login',2,now(),1,1,now(),1,''),
('Borrar marca login',@idModulo,@idGestion,'usuarioLoginBorrar','Esta acci&#243;n te permite borrar las marcas de login',2,now(),1,1,now(),1,'');

INSERT INTO sistema_gestiones (sg_nombreGestion,sg_idModulo,sg_parametroGestion,sg_descripcionGestion,sg_idEstado,sg_fechaIngreso,sg_idUsuarioIngreso,sg_idTipoEdicion,sg_fechaEdicion,sg_idUsuarioEdito,sg_motivoGestion) VALUES
('Usuarios Categor&#237;a',@idModulo,'usuariosCategorias','Es la gestion que controla las categorias de los usuarios',2,now(),1,1,now(),1,'');

SET @idGestion = (SELECT sg_idGestion FROM sistema_gestiones ORDER BY sg_idGestion DESC limit 1);

INSERT INTO sistema_acciones (sa_nombreAccion,sa_idModulo,sa_idGestion,sa_parametroAccion,sa_descripcionAccion,sa_idEstado,sa_fechaIngreso,sa_idUsuarioIngreso,sa_idTipoEdicion,sa_fechaEdicion,sa_idUsuarioEdito,sa_motivoAccion) VALUES
('Ficha Categor&#237;a Usuarios',@idModulo,@idGestion,'usuariosCategoriasFicha','Esta acci&#243;n te permite Reactivar la categor&#237;a de los usuarios',2,now(),1,1,now(),1,''),
('Listar Categor&#237;a Usuarios',@idModulo,@idGestion,'usuariosCategoriasListar','Esta acci&#243;n te permite listar la categor&#237;a de los usuarios',2,now(),1,1,now(),1,''),
('Ingresar Categor&#237;a',@idModulo,@idGestion,'usuariosCategoriasIngresar','Esta acci&#243;n te permite listar la categor&#237;as de los usuarios',2,now(),1,1,now(),1,''),
('Modificar Categor&#237;a',@idModulo,@idGestion,'usuariosCategoriasModificar','Esta acci&#243;n te permite ingresar las categor&#237;as de los usuarios',2,now(),1,1,now(),1,''),
('Activar Categor&#237;a',@idModulo,@idGestion,'usuariosCategoriasActivar','Esta acci&#243;n te permite Activar la categor&#237;a usuarios',2,now(),1,1,now(),1,''),
('Desactivar Categor&#237;a',@idModulo,@idGestion,'usuariosCategoriasDesactivar','Esta acci&#243;n te permite Desactivar la categor&#237;a usuarios',2,now(),1,1,now(),1,''),
('Borrar Categor&#237;a',@idModulo,@idGestion,'usuariosCategoriasBorrar','Esta acci&#243;n te permite Borrar la categor&#237;a usuarios',2,now(),1,1,now(),1,''),
('Reactivar Categor&#237;a',@idModulo,@idGestion,'usuariosCategoriasReactivar','Esta acci&#243;n te permite Reactivar la categor&#237;a de los usuarios',2,now(),1,1,now(),1,''),
('Listado Categor&#237;a Usuarios',@idModulo,@idGestion,'asociacionCategoriaListar','Esta acci&#243;n te permite listar la asociaci&#243;n de la categor&#237;as de los usuarios',2,now(),1,1,now(),1,''),
('Usuario Categor&#237;a Ingresar',@idModulo,@idGestion,'asociacionCategoriaIngresar','Esta acci&#243;n te permite ingresar la asociaci&#243;n de la categor&#237;as de los usuarios',2,now(),1,1,now(),1,''),
('Activar Categor&#237;a Usuarios',@idModulo,@idGestion,'asociacionCategoriaActivar','Esta acci&#243;n te permite Activar la asociaci&#243;n de la categor&#237;a usuarios',2,now(),1,1,now(),1,''),
('Desactivar Categor&#237;a Usuarios',@idModulo,@idGestion,'asociacionCategoriaDesactivar','Esta acci&#243;n te permite Desactivar la asociaci&#243;n de la categor&#237;a usuarios',2,now(),1,1,now(),1,''),
('Ingresar Permisos Categor&#237;a Usuario',@idModulo,@idGestion,'permisosIngresar','Esta acci&#243;n te permite ingresar permisos a las Categor&#237;a',2,now(),1,1,now(),1,''),
('Activar Permisos Categor&#237;a Usuarios',@idModulo,@idGestion,'permisosActivar','Esta acci&#243;n te permite Activar los permisos a las Categor&#237;a',2,now(),1,1,now(),1,''),
('Desactivar Permisos Categor&#237;a Usuarios',@idModulo,@idGestion,'permisosDesactivar','Esta acci&#243;n te permite Desactivar los permisos a las Categor&#237;as',2,now(),1,1,now(),1,'');

";

echo("\n <br> *** Instalando Configuracion Sistema *** <br> \n");

// Ingresamos los funcion de la funciones usuarios validar los distintos permisos
executarQuerry($sqlConfiguracion);

echo("\n <br> *** Configuracion Sistema Instalados *** <br> \n");




?>