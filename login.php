
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style5.css" />
  <title>Institucion Educativa Privada Ciencias</title>
</head>
<body>
    <section>
        <div class="form-box">
            <div class="form-value">
                <form action="validacion.php">
                    <h2>Login</h2>
                    <div class="inputbox">
                        <ion-icon name="mail-outline"></ion-icon>
                        <input type="email"  name="Email" narequired>
                        <label for="">Correo</label>
                    </div>
                    <div class="inputbox">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                        <input type="password" name="Contraseña" required>
                        <label for="">Contraseña</label>
                    </div>
                    <div class="forget">
                        <label for=""><input type="checkbox">RECORDAR  <a href="#">CONTRASEÑA</a></label>

                    </div>
                    <button>Ingresar</button>
                    <div class="register">
                        <p>Don't have a account <a href="registro.php">Register</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>