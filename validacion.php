<?php
// Iniciar la sesión al principio del script si es necesario
session_start();

// Activar la visualización de errores para depurar
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Detalles de la conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "proyecto";

// Verificar si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Crear la conexión
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verificar la conexión
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Recibir los datos del formulario de inicio de sesión
    $email = $_POST['Email'];
    $password = $_POST['Contraseña'];

    // Consultar la base de datos para el usuario con el correo electrónico proporcionado
    $stmt = $conn->prepare("SELECT * FROM usuario WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // El usuario existe, verificar la contraseña
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['Contraseña'])) {
            // Contraseña válida, inicio de sesión exitoso
            // Puedes almacenar información en la sesión si es necesario
            $_SESSION['user_id'] = $row['id']; // Ejemplo de almacenamiento de datos de usuario en la sesión
            
            // Redirigir a la página deseada
            header("Location: Libros.php");
            exit; // Asegúrate de salir del script después de redirigir
        } else {
            // Contraseña incorrecta
            echo "La contraseña es incorrecta. Por favor, inténtelo de nuevo.";
        }
    } else {
        // El usuario no existe
        echo "No se encontró un usuario con ese correo electrónico. Por favor, inténtelo de nuevo.";
    }

    // Cerrar la conexión
    $stmt->close();
    $conn->close();
}
?>
