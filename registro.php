<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Alumnos</title>
    <link rel="stylesheet" href="style2.css"> <!-- Asegúrate de que esta ruta es correcta -->
</head>
<body>
<header>
  <div class="form_main">
    <form class="form" action="insertar.php" method="POST">
        <p class="heading">Register</p>
        <p class="message">Sistema de ingreso para alumnos</p>
        <div class="flex">
          <div class="inputContainer">
              <input class="inputField" type="text" name="Nombre" placeholder="Nombre" required>
           
          </div>

          <div class="inputContainer">
              <input class="inputField" type="text" name="Apellido" placeholder="Apellido" required>
             
          </div>
        </div>  

        <div class="inputContainer">
            <input class="inputField" type="email" name="Email" placeholder="Email" required>
        
        </div>

        <div class="inputContainer">
            <input class="inputField" type="password" name="Contraseña" placeholder="Contraseña" required>
            
        </div>

        <div class="inputContainer">
            <input class="inputField" type="password" name="Conf_contra" placeholder="Confirmar contraseña" required>
            
        </div>
        
        <button type="submit" id="button">Registrar</button>
        <p class="signin">¿Ya tienes una cuenta? <a class="forgotLink" href="#">Iniciar sesión</a></p>
    </form>
  </div>
</header>
</body>
</html>