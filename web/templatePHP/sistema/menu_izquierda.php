<?php 

	include("configuracion/globales.php");

?>


<!-- el link -->
<li>
	<a>
		<i class='fa fa-desktop'></i> Sistema 
		<span class='fa fa-chevron-down'></span>
	</a>
	<ul class='nav child_menu'>
		<li class='sub_menu'>
			<form id="form1" action="sistema.php" method="POST">
				<!-- cosas del form -->
				<input type='hidden' name='modulo' value='sistema'>	
				<input type='hidden' name='gestion' value=''>
				<input type='hidden' name='formulario' value=''>
				<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
				<button class='btn btn-link' style="color:yellow;">
					<i class='fa fa-dashboard'></i>
					Dashboard
				</button>
			</form>	
		</li>
		<li>
			<a><i class='fa fa-desktop'></i>Gesti&#243;n Sistema 
				<span class='fa fa-chevron-down'></span>
			</a>
			<ul class='nav child_menu'>
				<li>
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->
						<input type='hidden' name='modulo' value='sistema'>	
						<input type='hidden' name='gestion' value='sistema'>
						<input type='hidden' name='formulario' value='modulosListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Modulos
						</button>
					</form>	
				</li>
				<li>
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->	
						<input type='hidden' name='modulo' value='sistema'>	
						<input type='hidden' name='gestion' value='sistema'>
						<input type='hidden' name='formulario' value='gestionesListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Gestiones
						</button>
					</form>	
				</li>
				<li>
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->	
						<input type='hidden' name='modulo' value='sistema'>	
						<input type='hidden' name='gestion' value='sistema'>
						<input type='hidden' name='formulario' value='accionesListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Acciones
						</button>
					</form>
				</li>
			</ul>
		</li>
		<li>
			<a><i class='fa fa-users'></i> Gesti&#243;n Usuarios
				<span class='fa fa-chevron-down'></span>
			</a>
			<ul class='nav child_menu'>		
				<li>	
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->	
						<input type='hidden' name='modulo' value='sistema'>	
						<input type='hidden' name='gestion' value='usuarios'>
						<input type='hidden' name='formulario' value='usuariosListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Usuarios
							
						</button>
					</form>
				</li>
				<li>		
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->
						<input type='hidden' name='modulo' value='sistema'>	
						<input type='hidden' name='gestion' value='usuarios'>
						<input type='hidden' name='formulario' value='usuariosTransaccionesListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Transacciones
						</button>
					</form>	
				</li>
				<li>		
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->
						<input type='hidden' name='modulo' value='sistema'>	
						<input type='hidden' name='gestion' value='usuarios'>
						<input type='hidden' name='formulario' value='usuariosLoginListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Login
						</button>
					</form>	
				</li>				
			</ul>
		</li>
		<li>
			<a><i class='fa fa-sitemap'></i>Gesti&#243;n Categor&#237;as
				<span class='fa fa-chevron-down'></span>
			</a>
			<ul class='nav child_menu'>
				<li>
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->
						<input type='hidden' name='modulo' value='sistema'>	
						<input type='hidden' name='gestion' value='usuariosCategorias'>
						<input type='hidden' name='formulario' value='usuariosCategoriasListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Categor&#237;as
						</button>
					</form>	
				</li>
			</ul>
		</li>
	</ul>
</li>

<!-- el link -->
<li>
	<a>
		<i class='fa fa-users'></i> Recursos Humanos 
		<span class='fa fa-chevron-down'></span>
	</a>
	<ul class='nav child_menu'>
		<li class='sub_menu'>
			<form id="form1" action="sistema.php" method="POST">
				<!-- cosas del form -->
				<input type='hidden' name='modulo' value='rrhh'>	
				<input type='hidden' name='gestion' value='personal'>
				<input type='hidden' name='formulario' value='dashboard'>
				<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
				<button class='btn btn-link' style="color:yellow;">
					<i class='fa fa-dashboard'></i>
					Dashboard
				</button>
			</form>	
		</li>
		<li>
			<a><i class='fa fa-desktop'></i>Gesti&#243;n Personal 
				<span class='fa fa-chevron-down'></span>
			</a>
			<ul class='nav child_menu'>
				<li>
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->	
						<input type='hidden' name='modulo' value='rrhh'>	
						<input type='hidden' name='gestion' value='personal'>
						<input type='hidden' name='formulario' value='personalListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Personal
						</button>
					</form>	
				</li>
			</ul>
		</li>
	</ul>
</li>
<li>
	<a>
		<i class='fa fa-users'></i> Clientes
		<span class='fa fa-chevron-down'></span>
	</a>
	<ul class='nav child_menu'>
		<li class='sub_menu'>
			<form id="form1" action="sistema.php" method="POST">
				<!-- cosas del form -->
				<input type='hidden' name='modulo' value='clientes'>	
				<input type='hidden' name='gestion' value='personas'>
				<input type='hidden' name='formulario' value='dashboard'>
				<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
				<button class='btn btn-link' style="color:yellow;">
					<i class='fa fa-dashboard'></i>
					Dashboard
				</button>
			</form>	
		</li>
		<li>
			<a><i class='fa fa-desktop'></i>Gesti&#243;n Personas
				<span class='fa fa-chevron-down'></span>
			</a>
			<ul class='nav child_menu'>
				<li>
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->	
						<input type='hidden' name='modulo' value='clientes'>	
						<input type='hidden' name='gestion' value='personas'>
						<input type='hidden' name='formulario' value='personasListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Personas
						</button>
					</form>	
				</li>
				<li>
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->	
						<input type='hidden' name='modulo' value='clientes'>	
						<input type='hidden' name='gestion' value='mediosComunicacion'>
						<input type='hidden' name='formulario' value='mediosComunicacionListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-comments-o'></i>
							Medios </br> Comunicacion
						</button>
					</form>	
				</li>
			</ul>
		</li>
	</ul>
</li>
<li>
	<a>
		<i class='fa fa-calendar'></i> Agenda
		<span class='fa fa-chevron-down'></span>
	</a>
	<ul class='nav child_menu'>
		<li class='sub_menu'>
			<form id="form1" action="sistema.php" method="POST">
				<!-- cosas del form -->
				<input type='hidden' name='modulo' value='agenda'>	
				<input type='hidden' name='gestion' value='citas'>
				<input type='hidden' name='formulario' value='dashboard'>
				<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
				<button class='btn btn-link' style="color:yellow;">
					<i class='fa fa-dashboard'></i>
					Dashboard
				</button>
			</form>	
		</li>
		<li>
			<form id="form1" action="sistema.php" method="POST">
				<!-- cosas del form -->	
				<input type='hidden' name='modulo' value='agenda'>	
				<input type='hidden' name='gestion' value='citas'>
				<input type='hidden' name='formulario' value='citasListar'>
				<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
				<button class='btn btn-link' style="color:white;">
					<i class='fa fa-list-alt'></i>
					Citas
				</button>
			</form>	
		</li>
	</ul>
</li>
<li>
	<a>
		<i class='fa fa-stethoscope'></i> Clinica
		<span class='fa fa-chevron-down'></span>
	</a>
	<ul class='nav child_menu'>
		<li class='sub_menu'>
			<form id="form1" action="sistema.php" method="POST">
				<!-- cosas del form -->
				<input type='hidden' name='modulo' value='clinica'>	
				<input type='hidden' name='gestion' value='seguimientos'>
				<input type='hidden' name='formulario' value='seguimientosListar'>
				<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
				<button class='btn btn-link' style="color:white;">
					<i class='fa fa-list-alt'></i>
					Seguimiento
				</button>
			</form>	
		</li>
		<li>
			<form id="form1" action="sistema.php" method="POST">
				<!-- cosas del form -->	
				<input type='hidden' name='modulo' value='clinica'>	
				<input type='hidden' name='gestion' value='controles'>
				<input type='hidden' name='formulario' value='controlesListar'>
				<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
				<button class='btn btn-link' style="color:white;">
					<i class='fa fa-list-alt'></i>
					Controles
				</button>
			</form>	
		</li>
		<li>
			<form id="form1" action="sistema.php" method="POST">
				<!-- cosas del form -->	
				<input type='hidden' name='modulo' value='clinica'>	
				<input type='hidden' name='gestion' value='analisis'>
				<input type='hidden' name='formulario' value='analisisListar'>
				<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
				<button class='btn btn-link' style="color:white;">
					<i class='fa fa-list-alt'></i>
					Analisis
				</button>
			</form>	
		</li>
				<li>
			<a><i class='fa fa-desktop'></i>Campos Extras
				<span class='fa fa-chevron-down'></span>
			</a>
			<ul class='nav child_menu'>
				<li>
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->
						<input type='hidden' name='modulo' value='clinica'>	
						<input type='hidden' name='gestion' value='campos'>
						<input type='hidden' name='formulario' value='camposListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Campos
						</button>
					</form>	
				</li>
				<li>
					<form id="form1" action="sistema.php" method="POST">
						<!-- cosas del form -->	
						<input type='hidden' name='modulo' value='clinica'>	
						<input type='hidden' name='gestion' value='campos'>
						<input type='hidden' name='formulario' value='extraListar'>
						<input type='hidden' name='idioma' value='<?=$IDIOMA?>'>
						<button class='btn btn-link' style="color:white;">
							<i class='fa fa-list-alt'></i>
							Campos Extras
						</button>
					</form>	
				</li>
			</ul>
		</li>
	</ul>
</li>

