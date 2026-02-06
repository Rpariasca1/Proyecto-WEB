<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institucion Privada Ciencias</title>
    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;700;900&display=swap" rel="stylesheet">
    <!-- APP CSS -->
    <link rel="stylesheet" href="app.css">
</head>

<body>

    <!-- NAV -->
    <div class="nav-wrapper">
        <div class="container">
            <div class="nav">
                <a href="#" class="logo">
                    <i class='bx bx-movie-play bx-tada main-color'></i>Privad <span class="main-color"> a </span> Ciencias
                </a>
                <ul class="nav-menu" id="nav-menu">
                    <li><a href="Libros.php">Inicio</a></li>
                    <li><a href="Libros.php">Categoria</a></li>
                    <li><a href="Libros.php">Tendencias</a></li>
                    <li><a href="Insertlibro.php">Subir Libro</a></li>
                    <li><a href="informacion.html">Información</a></li>
                    <li>
                        <a href="login.php" class="btn btn-hover">
                            <span>Ingresar</span>
                        </a>
                    </li>
                </ul>
                <!-- MOBILE MENU TOGGLE -->
                <div class="hamburger-menu" id="hamburger-menu">
                    <div class="hamburger"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- END NAV -->

    <!-- Contenido para subir historia y colocar imagen de portada -->
    <div class="container">
        <h2>Subir Historia</h2>
        <form action="procesar_historia.php" method="POST" enctype="multipart/form-data">
            <label for="titulo">Título de la Historia:</label><br>
            <input type="text" id="titulo" name="titulo" required><br><br>
            <label for="categoria">Categoría:</label><br>
            <select id="categoria" name="categoria" required>
                <option value="">Seleccionar categoría</option>
                <option value="Terror">Terror</option>
                <option value="Romance">Romance</option>
                <option value="Fantasía">Fantasía</option>
                <option value="Autobiografía">Autobiografía</option>
                <!-- Agrega más opciones según tus necesidades -->
            </select><br><br>
            <label for="imagen">Imagen de Portada:</label><br>
            <input type="file" id="imagen" name="imagen" accept="image/*" required><br><br>
            <label for="portada">Portada:</label><br>
            <input type="file" id="portada" name="portada" accept="image/*" required><br><br>
            <label for="historia">Historia:</label><br>
            <textarea id="historia" name="historia" rows="10" required></textarea><br><br>
            <input type="submit" value="Subir Historia">
        </form>
    </div>
    <!-- Fin del contenido -->

</body>

</html>