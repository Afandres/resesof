<?php include '../layouts/auth/headerAuth.php'; ?>

<h2 class="text-center mb-5">Crear Cuenta</h2>
<form method="post" action="../../controllers/auth/registerController.php" >
  <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example1cg">Nombre</label>
    <input type="text" id="form3Example1cg" class="form-control" name="nombre" required />
  </div>

   <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example4cdg">Documento</label>
    <input type="text" id="form3Example4cdg" class="form-control" name="doc" required />
  </div>

  <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example3cg">Nacionalidad</label>
    <input type="text" id="form3Example3cg" class="form-control" name="nacionalidad" required />
  </div>

  <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example4cg">Correo</label>
    <input type="email" id="form3Example4cg" class="form-control" name="correo" required />
  </div>

  <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example4cdg">Contraseña</label>
    <input type="password" id="form3Example4cdg" class="form-control" name="password" required />
  </div>
   <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example4cdg">Telefono</label>
    <input type="number" id="form3Example4cdg" class="form-control" name="telefono" required />
  </div>
   <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example4cdg">Fecha De Nacimiento</label>
    <input type="Date" id="form3Example4cdg" class="form-control" name="fecha_nacimiento" required />
  </div>
 <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example4cdg">Direccion</label>
    <input type="text" id="form3Example4cdg" class="form-control" name="direccion" required />
  </div>
   <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example4cdg">Idioma Preferido</label>
    <select name="idioma_preferido" id="" class="form-control" required>
      <option disabled selected>Seleccionar idioma</option>
      <option value="e.g.">EG</option>
      <option value="es">ES</option>
      <option value="en">EN</option>
    </select>
  </div>
  <div class="d-flex justify-content-center">
    <input type="submit" data-mdb-button-init
      data-mdb-ripple-init class="btn btn-success btn-block btn-lg gradient-custom-4 text-body">
  </div>

  <p class="text-center text-muted mt-5 mb-0">Tienes cuenta? <a href="./login.php"
      class="fw-bold text-body"><u>Inicia Seccion</u></a></p>
</form>

<?php include '../layouts/auth/footerAuth.php'; ?>