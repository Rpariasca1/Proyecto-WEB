<?php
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
    // Validar que todos los campos del formulario estén presentes
    if (empty($_POST['Nombre']) || empty($_POST['Apellido']) || empty($_POST['Email']) || empty($_POST['Contraseña']) || empty($_POST['Conf_contra'])) {
        echo "Por favor, complete todos los campos.";
        exit;
    }

    // Crear la conexión
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verificar la conexión
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Recibir los datos del formulario
    $nombre = $_POST['Nombre'];
    $apellido = $_POST['Apellido'];
    $email = $_POST['Email'];
    $password = $_POST['Contraseña'];
    $confirm_password = $_POST['Conf_contra'];

    // Verificar que las contraseñas coincidan
    if ($password !== $confirm_password) {
        echo "Las contraseñas no coinciden.";
        exit;
    }

    // Verificar si el correo electrónico ya existe
    $stmt = $conn->prepare("SELECT * FROM usuario WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "El correo electrónico ya está registrado.";
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();

    // Encriptar la contraseña
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insertar los datos en la base de datos
    $stmt = $conn->prepare("INSERT INTO usuario (Nombre, Apellido, Email, Contraseña) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $apellido, $email, $hashed_password);

    if ($stmt->execute() === TRUE) {
        // Registro exitoso, redirigir a la página de inicio de sesión
        header("Location: login.php");
        exit; // Asegúrate de salir del script después de redirigir
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
