<div class="container is-fluid mb-6">
	<h1 class="title">Usuarios</h1>
	<h2 class="subtitle">Nuevo usuario</h2>
</div>

<div class="container pb-6 pt-6">

	<form class="FormularioAjax" 
		  action="<?php echo APP_URL; ?>app/ajax/usuarioAjax.php" 
		  method="POST" 
		  autocomplete="off" 
		  enctype="multipart/form-data">

		<input type="hidden" name="modulo_usuario" value="registrar">

		<!-- 🔹 Datos personales -->
		<div class="columns">
		  	<div class="column">
		    	<div class="control">
					<label>Nombres</label>
				  	<input class="input" type="text" name="usuario_nombre" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}" maxlength="40" required>
				</div>
		  	</div>
		  	<div class="column">
		    	<div class="control">
					<label>Apellidos</label>
				  	<input class="input" type="text" name="usuario_apellido" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}" maxlength="40" required>
				</div>
		  	</div>
		</div>

		<!-- 🔹 Datos de acceso -->
		<div class="columns">
		  	<div class="column">
		    	<div class="control">
					<label>Usuario</label>
				  	<input class="input" type="text" name="usuario_usuario" pattern="[a-zA-Z0-9]{4,20}" maxlength="20" required>
				</div>
		  	</div>
		  	<div class="column">
		    	<div class="control">
					<label>Email</label>
				  	<input class="input" type="email" name="usuario_email" maxlength="70">
				</div>
		  	</div>
		</div>

		<!-- 🔹 Claves -->
		<div class="columns">
		  	<div class="column">
		    	<div class="control">
					<label>Clave</label>
				  	<input class="input" type="password" name="usuario_clave_1" pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100" required>
				</div>
		  	</div>
		  	<div class="column">
		    	<div class="control">
					<label>Repetir clave</label>
				  	<input class="input" type="password" name="usuario_clave_2" pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100" required>
				</div>
		  	</div>
		</div>

		<!-- 🔹 Foto -->
		<div class="columns">
		  	<div class="column">
				<div class="file has-name is-boxed">
					<label class="file-label">
						<input class="file-input" type="file" name="usuario_foto" accept=".jpg, .png, .jpeg">
						<span class="file-cta">
							<span class="file-label">
								Seleccione una foto
							</span>
						</span>
						<span class="file-name">JPG, JPEG, PNG. (MAX 5MB)</span>
					</label>
				</div>
		  	</div>
		</div>

		<hr>

		<!-- 🧾 Datos del socio -->
		<h3 class="title is-5 has-text-info">Datos del Socio</h3>

		<div class="columns">
			<div class="column">
				<div class="control">
					<label>DNI</label>
					<input class="input" type="text" name="socio_dni" pattern="[0-9]{8}" maxlength="8" minlength="8" required placeholder="Ej: 12345678">
					<p class="help is-info">Debe contener exactamente 8 dígitos numéricos.</p>
				</div>
			</div>
			<div class="column">
				<div class="control">
					<label>Número de Socio</label>
					<input class="input" type="text" name="socio_numsocio" maxlength="10" required placeholder="Ej: S0001">
				</div>
			</div>
		</div>

		<div class="columns">
			<div class="column">
				<div class="control">
					<label>Estado</label>
					<div class="select is-fullwidth">
						<select name="socio_estado">
							<option value="1" selected>Activo</option>
							<option value="0">Inactivo</option>
						</select>
					</div>
				</div>
			</div>
		</div>

		<!-- 🔹 Botones -->
		<p class="has-text-centered mt-4">
			<button type="reset" class="button is-link is-light is-rounded">Limpiar</button>
			<button type="submit" class="button is-info is-rounded">Guardar</button>
		</p>
	</form>
</div>
