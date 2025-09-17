
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario BD Prueba2</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body class="bg-light">
  <?php
    session_start(); 
  ?>
  <div class="container mt-5">
    <form action="insert.php" method="POST" class="p-4 bg-white border rounded shadow-sm">

      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
      </div>

      
      <div class="mb-3">
        <label for="apellido" class="form-label">Apellido</label>
        <input type="apellido" class="form-control" id="apellido" name="apellido" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>

      
      <div class="mb-3">
        <label for="domicilio" class="form-label">Domicilio</label>
        <input type="domicilio" class="form-control" id="domicilio" name="domicilio" required>
      </div>

      <div class="mb-3">
        <label for="telefono" class="form-label">Telefono</label>
        <input type="telefono" class="form-control" id="telefono" name="telefono" required>
      </div>

      <div class="mb-3">
        
        <label for="captcha" class="form-label">Captcha</label>
        <img src="captcha.php" alt="captcha.php">
        <input type="captcha" class="form-control" id="captcha" name="captcha" required>
      </div>

      <div class="g-recaptcha" data-sitekey="6Lf188crAAAAAL1vh6aPO0Jv8gWpgMArpA6soSUR" required></div>
      
      <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
  </div>

</body>
</html>