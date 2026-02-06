<?php

// Detalles de la conexión a la base de datos
$servername = "localhost"; // Cambia si tu servidor es diferente
$username = "root"; // Nombre de usuario de la base de datos
$password = ""; // Contraseña de la base de datos
$dbname = "proyecto"; // Nombre de tu base de datos

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Recibir los datos del formulario
$username = $_POST['username'];
$email = $_POST['email'];

// Verificar si se subió un nuevo avatar
if ($_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $avatar_tmp_name = $_FILES['avatar']['tmp_name'];
    $avatar_name = $_FILES['avatar']['name'];
    $avatar_ext = pathinfo($avatar_name, PATHINFO_EXTENSION);
    $avatar_new_name = uniqid('avatar_') . '.' . $avatar_ext;
    $avatar_destination = 'avatars/' . $avatar_new_name;
    
    // Mover el archivo de la carpeta temporal al destino
    if (move_uploaded_file($avatar_tmp_name, $avatar_destination)) {
        // Actualizar el avatar en la base de datos
        $stmt = $conn->prepare("UPDATE users SET avatar = ? WHERE email = ?");
        $stmt->bind_param("ss", $avatar_new_name, $email);
        $stmt->execute();
        $stmt->close();
    } else {
        echo "Error al subir el archivo del avatar.";
    }
}

// Actualizar el nombre de usuario y correo electrónico en la base de datos
$stmt = $conn->prepare("UPDATE users SET username = ? WHERE email = ?");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$stmt->close();

echo "Perfil actualizado exitosamente.";

// Cerrar la conexión
$conn->close();
?>