<?php


$arraySQL = array();

$arraySQL[] = "

    SET SESSION FOREIGN_KEY_CHECKS=0;
	DROP TABLE IF EXISTS sistema_estados;
	DROP TABLE IF EXISTS sistema_tipo_edicion;
	DROP TABLE IF EXISTS sistema_usuarios;
	DROP TABLE IF EXISTS sistema_modulos;
	DROP TABLE IF EXISTS sistema_gestiones;
	DROP TABLE IF EXISTS sistema_acciones;
	DROP TABLE IF EXISTS sistema_usuarios_categorias;
	DROP TABLE IF EXISTS sistema_usuarios_asociacion_categorias;
	DROP TABLE IF EXISTS sistema_usuarios_permisos;
	DROP TABLE IF EXISTS sistema_usuarios_categorias_permisos;
	DROP TABLE IF EXISTS sistema_login;
	DROP TABLE IF EXISTS sistema_usuarios_transaccion;
	DROP TABLE IF EXISTS sistema_historial;
	DROP TABLE IF EXISTS sistema_codigos_respuestas;
	SET SESSION FOREIGN_KEY_CHECKS=1;

";

$arraySQL[] = "
	CREATE TABLE `sistema_estados` (
		  `se_idEstado` int(3) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador de el estado que se encuentra los registros',
		  `se_nombreEstado` varchar(30) NOT NULL COMMENT 'Es el nombre de el estado',
		  `se_descripcionEstado` text COMMENT 'Es la descripcion de los estados de el sistema',
		  PRIMARY KEY (`se_idEstado`)
		) COMMENT='Esta tabla tiene la informacion de los distintos estado que ';
";

$arraySQL[] = "
	CREATE TABLE `sistema_tipo_edicion` (
		  `ste_idTipoEdicion` int(3) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador de tipo de edicion',
		  `ste_nombreTipoEdicion` varchar(30) NOT NULL COMMENT 'Es el nombre que lleva la edicion ',
		  `ste_descripcion` text COMMENT 'Es la descripcion de el registro',
		  PRIMARY KEY (`ste_idTipoEdicion`)
		) COMMENT='Esta tabla se encarga de administrar los tipo de edicion que';
";

$arraySQL[] = "					
	CREATE TABLE `sistema_usuarios` (
		  `su_idUsuario` int(10) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador de los usuarios',
		  `su_nombreUsuario` varchar(30) NOT NULL,
		  `su_mailUsuario` varchar(50) NOT NULL COMMENT 'Es el mail de le usuario',
		  `su_claveUsuario` text NOT NULL COMMENT 'Es la clave de el usuario la misma siempre se encuentra cifrada',
		  `su_imagenUsuario` varchar(10) DEFAULT NULL COMMENT 'Es el nombre de la imagen que utiliza el usaurio',
		  `su_descripcionUsuario` text COMMENT 'Este campo se utiliza para la descriopcion de el usuario',
		  `su_idEstado` int(3) NOT NULL COMMENT 'Es el identificador de el estado que se encuentra los registros',
		  `su_fechaIngreso` datetime NOT NULL COMMENT 'Es la fecha que se ingreo el registros y que usuario tiene permiso sobre el',
		  `su_idUsuarioIngreso` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `su_idTipoEdicion` int(3) NOT NULL COMMENT 'Es el identificador de tipo de edicion',
		  `su_fechaEdicion` datetime NOT NULL COMMENT 'Es la fecha que se realizo el ultima modificacion',
		  `su_idUsuarioEdito` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `su_motivoUsuario` text COMMENT 'Es el motivo por el cual se realizo el cambio en el registros',
		  `su_poder` enum('desarrollador','administrador','estandar','tester') NOT NULL COMMENT 'Es el identificador que se utiliza para saber si un usuario es desarrollador o super administrador  importate por que todo el sistema se basa en esto',
		  PRIMARY KEY (`su_idUsuario`),
		  KEY `su_idEstado` (`su_idEstado`),
		  KEY `su_idTipoEdicion` (`su_idTipoEdicion`),
		  KEY `su_idUsuarioIngreso` (`su_idUsuarioIngreso`),
		  KEY `su_idUsuarioEdito` (`su_idUsuarioEdito`),
		  CONSTRAINT `sistema_usuarios_ibfk_1` FOREIGN KEY (`su_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_ibfk_2` FOREIGN KEY (`su_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_ibfk_3` FOREIGN KEY (`su_idUsuarioIngreso`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_ibfk_4` FOREIGN KEY (`su_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION
		) COMMENT='Esta tabla se encarga de administra los usuarios que funcion';
";

$arraySQL[] = "					
	CREATE TABLE `sistema_modulos` (
		  `sm_idModulo` int(4) NOT NULL AUTO_INCREMENT COMMENT 'Es el identicador de modulo',
		  `sm_nombreModulo` varchar(40) NOT NULL COMMENT 'Es el nombre Oficial de el modiulo',
		  `sm_parametroModulo` varchar(20) NOT NULL COMMENT 'Es el nombre de el paramatro que se envia para en los request y habilita a los permisos ',
		  `sm_descripcionModulo` text COMMENT 'Es la descripcion de el modulo',
		  `sm_idEstado` int(3) NOT NULL COMMENT 'Es el estado que se encuentra el modulo dependiendo si se muestra en pantalla o si se puede acceder a sus funciones \r\n',
		  `sm_fechaIngreso` datetime NOT NULL COMMENT 'Es la fecha que se ingreso el modulo',
		  `sm_idUsuarioIngreso` int(10) DEFAULT NULL COMMENT 'Es el identificador de los usuarios',
		  `sm_idTipoEdicion` int(3) NOT NULL COMMENT 'Es el identificador de tipo de edicion',
		  `sm_fechaEdicion` datetime NOT NULL COMMENT 'Es la fecha que se edito el registro',
		  `sm_idUsuarioEdito` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sm_motivoModulo` text COMMENT 'Es el motivo por el cual se realizo la modificacion',
		  PRIMARY KEY (`sm_idModulo`),
		  KEY `sm_idEstado` (`sm_idEstado`),
		  KEY `sm_idTipoEdicion` (`sm_idTipoEdicion`),
		  KEY `sm_idUsuarioEdito` (`sm_idUsuarioEdito`),
		  KEY `sm_idUsuarioIngreso` (`sm_idUsuarioIngreso`),
		  CONSTRAINT `sistema_modulos_ibfk_1` FOREIGN KEY (`sm_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_modulos_ibfk_2` FOREIGN KEY (`sm_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_modulos_ibfk_3` FOREIGN KEY (`sm_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_modulos_ibfk_4` FOREIGN KEY (`sm_idUsuarioIngreso`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION
		) COMMENT='Esta tabla maneja los registros de los distintos modulos ins';
";

$arraySQL[] = "				
	CREATE TABLE `sistema_gestiones` (
		  `sg_idGestion` int(5) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador de la gestion',
		  `sg_nombreGestion` varchar(100) NOT NULL COMMENT 'Es el nombre de la gestion',
		  `sg_idModulo` int(4) NOT NULL COMMENT 'Es el identicador de modulo',
		  `sg_parametroGestion` varchar(30) NOT NULL COMMENT 'Es el parametro que identifica la gestion que se esta trabajando',
		  `sg_descripcionGestion` text COMMENT 'Es la descripcion de la gestion',
		  `sg_idEstado` int(3) NOT NULL COMMENT 'Es el identificador de el estado que se encuentra los registros',
		  `sg_fechaIngreso` datetime NOT NULL COMMENT 'Es la fecha que se ingreso el registro',
		  `sg_idUsuarioIngreso` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sg_idTipoEdicion` int(3) NOT NULL COMMENT 'Es el identificador de tipo de edicion',
		  `sg_fechaEdicion` datetime NOT NULL COMMENT 'Es la fecha que se ingreso el registro',
		  `sg_idUsuarioEdito` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sg_motivoGestion` text COMMENT 'Es el motivo por el cual se realizo el cambio',
		  PRIMARY KEY (`sg_idGestion`),
		  KEY `sg_idEstado` (`sg_idEstado`),
		  KEY `sg_idModulo` (`sg_idModulo`),
		  KEY `sg_idTipoEdicion` (`sg_idTipoEdicion`),
		  KEY `sg_idUsuarioEdito` (`sg_idUsuarioEdito`),
		  KEY `sg_idUsuarioIngreso` (`sg_idUsuarioIngreso`),
		  CONSTRAINT `sistema_gestiones_ibfk_1` FOREIGN KEY (`sg_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_gestiones_ibfk_2` FOREIGN KEY (`sg_idModulo`) REFERENCES `sistema_modulos` (`sm_idModulo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_gestiones_ibfk_3` FOREIGN KEY (`sg_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_gestiones_ibfk_4` FOREIGN KEY (`sg_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_gestiones_ibfk_5` FOREIGN KEY (`sg_idUsuarioIngreso`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION
		) COMMENT='Esta tabla guarada la inforacion de las gestiones que hay habilitadas';
";

$arraySQL[] = "	
	CREATE TABLE `sistema_acciones` (
		  `sa_idAccion` int(5) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador de la accion que se puede realizar en el sistema',
		  `sa_nombreAccion` varchar(100) NOT NULL COMMENT 'Esta tabla contiene los nombre de los permisos ',
		  `sa_idModulo` int(4) NOT NULL COMMENT 'Es el identicador de modulo',
		  `sa_idGestion` int(5) NOT NULL COMMENT 'Es el identificador de la gestion',
		  `sa_parametroAccion` varchar(40) NOT NULL COMMENT 'Es el parametro y la accion a ejecutar',
		  `sa_descripcionAccion` text COMMENT 'Este campo contiene la descripcion de las acciones del sistema',
		  `sa_idEstado` int(3) DEFAULT NULL COMMENT 'Es el identificador de el estado que se encuentra los registros',
		  `sa_fechaIngreso` datetime DEFAULT NULL,
		  `sa_idUsuarioIngreso` int(10) DEFAULT NULL COMMENT 'Es el identificador de los usuarios',
		  `sa_idTipoEdicion` int(3) DEFAULT NULL COMMENT 'Es el identificador de tipo de edicion',
		  `sa_fechaEdicion` datetime DEFAULT NULL,
		  `sa_idUsuarioEdito` int(10) DEFAULT NULL COMMENT 'Es el identificador de los usuarios',
		  `sa_motivoAccion` text COMMENT 'Es el motivo por el cual se modifica el registro',
		  PRIMARY KEY (`sa_idAccion`),
		  KEY `sa_idEstado` (`sa_idEstado`),
		  KEY `sa_idGestion` (`sa_idGestion`),
		  KEY `sa_idModulo` (`sa_idModulo`),
		  KEY `sa_idTipoEdicion` (`sa_idTipoEdicion`),
		  KEY `sa_idUsuarioIngreso` (`sa_idUsuarioIngreso`),
		  KEY `sa_idUsuarioEdito` (`sa_idUsuarioEdito`),
		  CONSTRAINT `sistema_acciones_ibfk_1` FOREIGN KEY (`sa_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_acciones_ibfk_2` FOREIGN KEY (`sa_idGestion`) REFERENCES `sistema_gestiones` (`sg_idGestion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_acciones_ibfk_3` FOREIGN KEY (`sa_idModulo`) REFERENCES `sistema_modulos` (`sm_idModulo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_acciones_ibfk_4` FOREIGN KEY (`sa_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_acciones_ibfk_5` FOREIGN KEY (`sa_idUsuarioIngreso`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_acciones_ibfk_6` FOREIGN KEY (`sa_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION
		) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Esta tabla guarda la inforacion de las distintas acciones qu';
";

$arraySQL[] = "			
	CREATE TABLE `sistema_usuarios_categorias` (
		  `suc_idUsuarioCategoria` int(3) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador de la categoria de usuarios',
		  `suc_nombreUsuarioCategoria` varchar(30) NOT NULL COMMENT 'Es el nombre de la categoria de el usuario',
		  `suc_descripcionUsuarioCategoria` text COMMENT 'Es la descripcion de las categorias de los usuarios',
		  `suc_idEstado` int(3) NOT NULL COMMENT 'Es el identificador de el estado que se encuentra los registros',
		  `suc_fechaIngreso` datetime NOT NULL COMMENT 'Es la fecha que se ingreso la categoria',
		  `suc_idUsuarioIngreso` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `suc_idTipoEdicion` int(3) NOT NULL COMMENT 'Es el identificador de tipo de edicion',
		  `suc_fechaEdicion` datetime NOT NULL COMMENT 'Es la fecha que se edito el registro',
		  `suc_idUsuarioEdito` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `suc_motivoUsuarioCategoria` text COMMENT 'Es el motivo por el cual se realizo un cambio',
		  PRIMARY KEY (`suc_idUsuarioCategoria`),
		  KEY `suc_idEstado` (`suc_idEstado`),
		  KEY `suc_idTipoEdicion` (`suc_idTipoEdicion`),
		  KEY `suc_idUsuarioEdito` (`suc_idUsuarioEdito`),
		  KEY `suc_idUsuarioIngreso` (`suc_idUsuarioIngreso`),
		  CONSTRAINT `sistema_usuarios_categorias_ibfk_1` FOREIGN KEY (`suc_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_categorias_ibfk_2` FOREIGN KEY (`suc_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_categorias_ibfk_3` FOREIGN KEY (`suc_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_categorias_ibfk_4` FOREIGN KEY (`suc_idUsuarioIngreso`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION
		) COMMENT='Esta tabla Administra las categorias de los distintos usuari';
";

$arraySQL[] = "	
	CREATE TABLE `sistema_usuarios_asociacion_categorias` (
		  `suac_idUsuarioAsociacionCategoria` int(15) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador que une la categoria ',
		  `suac_idUsuario` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `suac_idUsuarioCategoria` int(3) NOT NULL COMMENT 'Es el identificador de la categoria de usuarios',
		  `suac_idEstado` int(3) NOT NULL COMMENT 'Es el identificador de el estado que se encuentra los registros',
		  `suac_fechaIngreso` datetime NOT NULL COMMENT 'Es la fecha que se ingreso el registros',
		  `suac_idUsuarioIngreso` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `suac_idTipoEdicion` int(3) NOT NULL COMMENT 'Es el identificador de tipo de edicion',
		  `suac_fechaEdicion` datetime NOT NULL COMMENT 'Es la fecha que se modifico el registros',
		  `suac_idUsuarioEdito` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `suac_motivoAsociacion` text COMMENT 'Es el motivo por el cual se ingreso el registros',
		  PRIMARY KEY (`suac_idUsuarioAsociacionCategoria`),
		  KEY `suac_idEstado` (`suac_idEstado`),
		  KEY `suac_idTipoEdicion` (`suac_idTipoEdicion`),
		  KEY `suac_idUsuarioEdito` (`suac_idUsuarioEdito`),
		  KEY `suac_idUsuario` (`suac_idUsuario`),
		  KEY `suac_idUsuarioIngreso` (`suac_idUsuarioIngreso`),
		  KEY `suac_idUsuarioCategoria` (`suac_idUsuarioCategoria`),
		  CONSTRAINT `sistema_usuarios_asociacion_categorias_ibfk_1` FOREIGN KEY (`suac_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_asociacion_categorias_ibfk_2` FOREIGN KEY (`suac_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_asociacion_categorias_ibfk_3` FOREIGN KEY (`suac_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_asociacion_categorias_ibfk_4` FOREIGN KEY (`suac_idUsuario`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_asociacion_categorias_ibfk_5` FOREIGN KEY (`suac_idUsuarioIngreso`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_asociacion_categorias_ibfk_6` FOREIGN KEY (`suac_idUsuarioCategoria`) REFERENCES `sistema_usuarios_categorias` (`suc_idUsuarioCategoria`) ON DELETE NO ACTION ON UPDATE NO ACTION
		) COMMENT='Esta tabla guarda la informacion de la asociacion que tiene ';
";


$arraySQL[] = "	
	CREATE TABLE `sistema_usuarios_permisos` (
		  `sup_idPermisoUsuario` int(15) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificar de permiso en el sistema\r\n',
		  `sup_idUsuario` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sup_idModulo` int(4) NOT NULL COMMENT 'Es el identicador de modulo',
		  `sup_idGestion` int(5) NOT NULL COMMENT 'Es el identificador de la gestion',
		  `sup_idAccion` int(5) NOT NULL COMMENT 'Es el permiso que tiene el usuario ',
		  `sup_idEstado` int(3) NOT NULL COMMENT 'Es el identificador de el estado que se encuentra el permiso\r\n',
		  `sup_fechaIngreso` datetime NOT NULL COMMENT 'Es la fecha que se ingreso el permiso\r\n',
		  `sup_idUsuarioIngreso` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sup_idTipoEdicion` int(3) DEFAULT NULL COMMENT 'Es el identificador de tipo de edicion',
		  `sup_fechaEdicion` datetime NOT NULL COMMENT 'ES la fecha que se edito el registro',
		  `sup_idUsuarioEdito` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sup_motivoPermisoUsuario` text COMMENT 'Es la fecha que se edito el registro\r\n',
		  PRIMARY KEY (`sup_idPermisoUsuario`),
		  KEY `sup_idAccion` (`sup_idAccion`),
		  KEY `sup_idEstado` (`sup_idEstado`),
		  KEY `sup_idGestion` (`sup_idGestion`),
		  KEY `sup_idModulo` (`sup_idModulo`),
		  KEY `sup_idTipoEdicion` (`sup_idTipoEdicion`),
		  KEY `sup_idUsuarioEdito` (`sup_idUsuarioEdito`),
		  KEY `sup_idUsuarioIngreso` (`sup_idUsuarioIngreso`),
		  KEY `sup_idUsuario` (`sup_idUsuario`),
		  CONSTRAINT `sistema_usuarios_permisos_ibfk_1` FOREIGN KEY (`sup_idAccion`) REFERENCES `sistema_acciones` (`sa_idAccion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_permisos_ibfk_2` FOREIGN KEY (`sup_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_permisos_ibfk_3` FOREIGN KEY (`sup_idGestion`) REFERENCES `sistema_gestiones` (`sg_idGestion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_permisos_ibfk_4` FOREIGN KEY (`sup_idModulo`) REFERENCES `sistema_modulos` (`sm_idModulo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_permisos_ibfk_5` FOREIGN KEY (`sup_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_permisos_ibfk_6` FOREIGN KEY (`sup_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_permisos_ibfk_7` FOREIGN KEY (`sup_idUsuarioIngreso`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_permisos_ibfk_8` FOREIGN KEY (`sup_idUsuario`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION
		) COMMENT='Esta tabla se encarga de almacenar los permisos de los usuar';
";

$arraySQL[] = "		
	CREATE TABLE `sistema_usuarios_categorias_permisos` (
		  `sucp_idPermisoCategoria` bigint(15) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador del permiso que tiene la categoria',
		  `sucp_idUsuarioCategoria` int(3) NOT NULL COMMENT 'Es el identificador de la categoria de usuarios',
		  `sucp_idModulo` int(4) NOT NULL COMMENT 'Es el identicador de modulo',
		  `sucp_idGestion` int(5) NOT NULL COMMENT 'Es el identificador de la gestion',
		  `sucp_idAccion` int(5) NOT NULL COMMENT 'Es el identificador de la accion que se puede realizar en el sistema',
		  `sucp_idEstado` int(3) NOT NULL COMMENT 'Es el identificador de el estado que se encuentra los registros',
		  `sucp_fechaIngreso` datetime NOT NULL COMMENT 'Es la fecha que se ingreso el egistro',
		  `sucp_idUsuarioIngreso` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sucp_idTipoEdicion` int(3) NOT NULL COMMENT 'Es el identificador de tipo de edicion',
		  `sucp_fechaEdicion` datetime NOT NULL COMMENT 'Es la fecha que se edito el registro',
		  `sucp_idUsuarioEdito` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sucp_motivoPermisoCategoria` text COMMENT 'Es el motivo que por el cual se modifico el registro',
		  PRIMARY KEY (`sucp_idPermisoCategoria`),
		  KEY `sucp_idAccion` (`sucp_idAccion`),
		  KEY `sucp_idEstado` (`sucp_idEstado`),
		  KEY `sucp_idGestion` (`sucp_idGestion`),
		  KEY `sucp_idModulo` (`sucp_idModulo`),
		  KEY `sucp_idTipoEdicion` (`sucp_idTipoEdicion`),
		  KEY `sucp_idUsuarioIngreso` (`sucp_idUsuarioIngreso`),
		  KEY `sucp_idUsuarioEdito` (`sucp_idUsuarioEdito`),
		  KEY `sucp_idUsuarioCategoria` (`sucp_idUsuarioCategoria`),
		  CONSTRAINT `sistema_usuarios_categorias_permisos_ibfk_1` FOREIGN KEY (`sucp_idAccion`) REFERENCES `sistema_acciones` (`sa_idAccion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_categorias_permisos_ibfk_2` FOREIGN KEY (`sucp_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_categorias_permisos_ibfk_3` FOREIGN KEY (`sucp_idGestion`) REFERENCES `sistema_gestiones` (`sg_idGestion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_categorias_permisos_ibfk_4` FOREIGN KEY (`sucp_idModulo`) REFERENCES `sistema_modulos` (`sm_idModulo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_categorias_permisos_ibfk_5` FOREIGN KEY (`sucp_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_categorias_permisos_ibfk_6` FOREIGN KEY (`sucp_idUsuarioIngreso`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_categorias_permisos_ibfk_7` FOREIGN KEY (`sucp_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_categorias_permisos_ibfk_8` FOREIGN KEY (`sucp_idUsuarioCategoria`) REFERENCES `sistema_usuarios_categorias` (`suc_idUsuarioCategoria`) ON DELETE NO ACTION ON UPDATE NO ACTION
		) COMMENT='Esta tabla guarda la inforacion de los permisos que pueden t';
";

$arraySQL[] = "		
	CREATE TABLE `sistema_login` (
		  `sl_idLogin` bigint(250) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador del los registors del login',
		  `sl_idUsuario` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sl_horaLogin` time NOT NULL,
		  `sl_fechaLogin` date NOT NULL COMMENT 'Es la fecha que pertenece el logeo',
		  `sl_tipoLogin` enum('Entrada','Salida','Descanso','Retorno','Error') NOT NULL COMMENT 'Es el tipo de movimiento de ',
		  `sl_idEstado` int(3) NOT NULL COMMENT 'Es el identificador de el estado que se encuentra los registros',
		  `sl_fechaIngreso` datetime NOT NULL COMMENT 'Es la fecha que se ingreso el registro',
		  `sl_idUsuarioIngreso` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sl_idTipoEdicion` int(3) NOT NULL COMMENT 'Es el identificador de tipo de edicion',
		  `sl_fechaEdicion` datetime NOT NULL COMMENT 'Es la fecha que se edito el registro',
		  `sl_idUsuarioEdito` int(10) NOT NULL COMMENT 'Es el identificador de los usuarios',
		  `sl_motivoLogin` text COMMENT 'Es el motivo por el cual se realizo el cambio',
		  PRIMARY KEY (`sl_idLogin`),
		  KEY `sl_idEstado` (`sl_idEstado`),
		  KEY `sl_idTipoEdicion` (`sl_idTipoEdicion`),
		  KEY `sl_idUsuarioEdito` (`sl_idUsuarioEdito`),
		  KEY `sl_idUsuario` (`sl_idUsuario`),
		  KEY `sl_idUsuarioIngreso` (`sl_idUsuarioIngreso`),
		  CONSTRAINT `sistema_login_ibfk_1` FOREIGN KEY (`sl_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_login_ibfk_2` FOREIGN KEY (`sl_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_login_ibfk_3` FOREIGN KEY (`sl_idUsuarioEdito`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_login_ibfk_4` FOREIGN KEY (`sl_idUsuario`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_login_ibfk_5` FOREIGN KEY (`sl_idUsuarioIngreso`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION
		)  COMMENT='En esta tabla se guarda el las entradas y salida del sistema';
";

$arraySQL[] = "			
	CREATE TABLE `sistema_usuarios_transaccion` (
		  `sut_idTransaccionUsuario` bigint(255) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador de la transaccion realizada ',
		  `stu_codigoTransaccion` varchar(200) NOT NULL COMMENT 'Es un codigo aleatoreamente se que genra para no repetir la transaccion',
		  `sut_idUsuario` int(10) NOT NULL COMMENT 'Es el identificador de el usuario que realizo la transaccion',
		  `sut_idModulo` int(4) NOT NULL COMMENT 'Es el modulo que se intento relizar la transaccion',
		  `sut_idGestion` int(5) NOT NULL COMMENT 'Es la gestion que se intento realizar la transaccion',
		  `sut_idAccion` int(5) NOT NULL COMMENT 'Es el identificador de la accion que se puede realizar en el sistema',
		  `sut_idRegistro` bigint(255) DEFAULT NULL COMMENT 'Es el registro que intento modificar el usuario no lleva llave foranea por que puede ser cualqueriera',
		  `sut_codigoRespuesta` bigint(100) DEFAULT NULL COMMENT 'Es el codigo de respuesta de la transaccion',
		  `sut_idEstado` int(3) NOT NULL COMMENT 'Es el estado que se encuentra la transaccion',
		  `sut_fechaInicioTransaccion` datetime NOT NULL COMMENT 'Es la fecha que se inicio la transaccion',
		  `sut_fechaFinTransaccion` datetime NOT NULL COMMENT 'Es la fecha que se competa la transaccion',
		  `sut_detalle` text NOT NULL COMMENT 'Es el detalle de la transaccion es propio de el sistema',
		  PRIMARY KEY (`sut_idTransaccionUsuario`),
		  KEY `sut_idAccion` (`sut_idAccion`),
		  KEY `sut_idEstado` (`sut_idEstado`),
		  KEY `sut_idGestion` (`sut_idGestion`),
		  KEY `sut_idModulo` (`sut_idModulo`),
		  KEY `sut_idUsuario` (`sut_idUsuario`),
		  CONSTRAINT `sistema_usuarios_transaccion_ibfk_1` FOREIGN KEY (`sut_idAccion`) REFERENCES `sistema_acciones` (`sa_idAccion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_transaccion_ibfk_2` FOREIGN KEY (`sut_idEstado`) REFERENCES `sistema_estados` (`se_idEstado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_transaccion_ibfk_3` FOREIGN KEY (`sut_idGestion`) REFERENCES `sistema_gestiones` (`sg_idGestion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_transaccion_ibfk_4` FOREIGN KEY (`sut_idModulo`) REFERENCES `sistema_modulos` (`sm_idModulo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_usuarios_transaccion_ibfk_5` FOREIGN KEY (`sut_idUsuario`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION
		) COMMENT='En esta tabla se guardan todas las transacciones que reaiza ';
";

$arraySQL[] = "			
	CREATE TABLE `sistema_historial` (
		  `sh_idHistorial` bigint(255) NOT NULL AUTO_INCREMENT COMMENT 'Es el identificador del numero de modificacion realizado en el sistema',
		  `sh_nombreTabla` varchar(200) DEFAULT NULL,
		  `sh_idRegistro` bigint(255) DEFAULT NULL,
		  `sh_idTipoEdicion` int(3) DEFAULT NULL COMMENT 'Es el identificador de tipo de edicion',
		  `sh_fechaIngreso` datetime DEFAULT NULL COMMENT 'Es la fecha que se realizo el cambio',
		  `sh_idUsuario` int(10) DEFAULT NULL COMMENT 'Es el identificador de los usuarios',
		  `sh_valorRegistro` longtext COMMENT 'Es el valor que tenia el registro',
		  PRIMARY KEY (`sh_idHistorial`),
		  KEY `sh_idTipoEdicion` (`sh_idTipoEdicion`),
		  KEY `sh_idUsuario` (`sh_idUsuario`),
		  CONSTRAINT `sistema_historial_ibfk_1` FOREIGN KEY (`sh_idTipoEdicion`) REFERENCES `sistema_tipo_edicion` (`ste_idTipoEdicion`) ON DELETE NO ACTION ON UPDATE NO ACTION,
		  CONSTRAINT `sistema_historial_ibfk_2` FOREIGN KEY (`sh_idUsuario`) REFERENCES `sistema_usuarios` (`su_idUsuario`) ON DELETE NO ACTION ON UPDATE NO ACTION
		) COMMENT='Esta tabla guarda la informacion historica de los movimiento';
";

$arraySQL[] = "			
	CREATE TABLE `sistema_codigos_respuestas` (
		  `scr_idCodigo` varchar(5) NOT NULL COMMENT 'Es el numero identificador de codigo, Este mismo no es autoincremar sino asignado a mano',
		  `scr_nombreCodigo` varchar(200) NOT NULL COMMENT 'Es el nombre de el codigo',
		  `scr_parametroCodigo` varchar(20) NOT NULL,
		  `scr_descripcionCodigo` text COMMENT 'es la descripcion de el codigo',
		  `scr_tipoCodigo` enum('positivo','negativo') NOT NULL COMMENT 'Es el tipo de codigo ',
		  PRIMARY KEY (`scr_idCodigo`)
		) COMMENT='Esta tabla cuarda los distinto codigo de respuesta del siste';
";


echo("\n <br> *** Instalando Base Datos *** \n");
//executarQuerry($sqlBaseDatos);
echo("\n <br> *** Instalando Tablas *** \n");
foreach($arraySQL as $key => $SQL){

	executarQuerry($SQL);

}
//executarQuerry($sqlTabla);
echo("\n <br> *** Tablas Instaladas *** <br> \n");



?>