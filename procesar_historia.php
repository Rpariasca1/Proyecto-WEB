<?php
// Iniciar la sesión para acceder a las variables de sesión
session_start();

// Paso 1: Conectarse a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "proyecto";
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Definir un array asociativo con las categorías predefinidas y sus IDs correspondientes
$categorias_predefinidas = array(
    "Terror" => 1,
    "Romance" => 2,
    "Fantasía" => 3,
    "Autobiografía" => 4
);

// Paso 2: Recibir datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST["titulo"];
    $categoria_nombre = $_POST["categoria"]; // Recibir el nombre de la categoría desde el formulario
    $imagen = $_FILES["imagen"]["name"]; // Obtener el nombre del archivo de imagen
    $portada = $_FILES["portada"]["name"]; // Obtener el nombre del archivo de portada
    $historia = $_POST["historia"];
    $IdUsuario = $_SESSION["IdUsuario"]; // Obtener el IdUsuario desde la sesión

    // Directorio donde almacenar las imágenes
    $directorio_imagen = "C:/xampp/htdocs/Proyectoweb/Proyectoweb/Imagenes/";
    $directorio_portada = "C:/xampp/htdocs/Proyectoweb/Proyectoweb/Imagenes/";

    // Verificar si la categoría seleccionada está entre las categorías predefinidas
    if (array_key_exists($categoria_nombre, $categorias_predefinidas)) {
        $categoria_id = $categorias_predefinidas[$categoria_nombre];

        // Mover archivos subidos a los directorios correspondientes
        $imagen_subida = move_uploaded_file($_FILES["imagen"]["tmp_name"], $directorio_imagen . $imagen);
        $portada_subida = move_uploaded_file($_FILES["portada"]["tmp_name"], $directorio_portada . $portada);

        if ($imagen_subida && $portada_subida) {
            // Archivos subidos correctamente, ahora insertar en la base de datos
            $stmt = $conn->prepare("INSERT INTO libros (titulo, IdCategoria, IdUsuario, imagen, portada, historia) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("siisss", $titulo, $categoria_id, $IdUsuario, $imagen, $portada, $historia);

            if ($stmt->execute()) {
                echo "El libro se ha guardado correctamente.";
            } else {
                echo "Error al guardar el libro: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error al subir los archivos.";
        }
    } else {
        echo "Categoría inválida.";
    }
}

// Paso 5: Cerrar la conexión
$conn->close();
?>