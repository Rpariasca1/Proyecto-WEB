<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "proyecto";

// Obtener el título y autor del libro desde la URL
$titulo = $_GET['titulo'];

// Realizar la consulta para obtener la historia del libro
$conn = new mysqli($servername, $username, $password, $dbname);
$stmt = $conn->prepare("SELECT historia FROM librosC WHERE nombre = ? ");
$stmt->bind_param("ss", $titulo, );
$stmt->execute();
$result = $stmt->get_result();

// Verificar si se encontró la historia
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $historia = $row['historia'];
} else {
    $historia = "Historia no encontrada";
}

// Cerrar la conexión
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historia del Libro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <button id="modeButton" onclick="toggleMode()">Modo Nocturno</button>
    <div class="container">
        <h1><?php echo htmlspecialchars($titulo); ?></h1>
        <p><?php echo nl2br(htmlspecialchars($historia)); ?></p>
    </div>

    <script>
        function toggleMode() {
            document.body.classList.toggle('dark-mode');
            const button = document.getElementById('modeButton');
            if (document.body.classList.contains('dark-mode')) {
                button.textContent = 'Modo Diurno';
            } else {
                button.textContent = 'Modo Nocturno';
            }
        }
    </script>
</body>
</html>
