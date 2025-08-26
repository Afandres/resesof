<?php include '../layouts/auth/headerAuth.php'; ?>

<h2 class="text-center mb-5">Iniciar Seccion</h2>
<form method="post" action="../../controllers/auth/loguinController.php" >

  <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example4cg"> Correo</label>
    <input type="email" id="form3Example4cg" class="form-control" name="correo" required />
  </div>

  <div data-mdb-input-init class="form-outline mb-4">
    <label class="form-label" for="form3Example4cdg">Contraseña</label>
    <input type="password" id="form3Example4cdg" class="form-control" name="password" required />
  </div>

  <div class="d-flex justify-content-center">
    <input type="submit" data-mdb-button-init
      data-mdb-ripple-init class="btn btn-success btn-block btn-lg gradient-custom-4 text-white">
  </div>

  <p class="text-center text-muted mt-5 mb-0">No tienes cuenta? <a href="./register.php"
      class="fw-bold text-body"><u>Crear Cuenta</u></a></p>
</form>

<?php include '../layouts/auth/footerAuth.php'; ?>