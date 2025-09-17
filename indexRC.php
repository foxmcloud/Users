<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Formulario con Google reCAPTCHA v2</title>
  <!-- Script oficial de Google reCAPTCHA (v2 checkbox) -->
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
  <h1>Ejemplo reCAPTCHA v2</h1>

  <form id="contactForm" action="verify.php" method="POST">
    <label for="nombre">Nombre</label><br>
    <input id="nombre" name="nombre" required /><br><br>

    <label for="email">Email</label><br>
    <input id="email" name="email" type="email" required /><br><br>

    <!-- reCAPTCHA widget: reemplaza TU_SITE_KEY -->
    <div class="g-recaptcha" data-sitekey='6Lf188crAAAAAL1vh6aPO0Jv8gWpgMArpA6soSUR'></div>
    <br>

    <button type="submit">Enviar</button>
  </form>

  <script>
    // Prevent submission if recaptcha no está completado (capa extra de seguridad en cliente)
    document.getElementById('contactForm').addEventListener('submit', function (e) {
      var response = grecaptcha.getResponse();
      if (!response || response.length === 0) {
        e.preventDefault();
        alert('Por favor completa el reCAPTCHA antes de enviar.');
      }
      // si quieres, puedes enviar via fetch/AJAX en vez de submit normal
    });
  </script>
</body>
</html>
