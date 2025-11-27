<?php
require_once 'config/db.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $password2 = trim($_POST['password2']);

    if(empty($username) || empty($password) || empty($password2)) {
        $error = "Todos los campos son obligatorios.";
    } elseif($password !== $password2) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0) {
            $error = "El nombre de usuario ya existe.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt2->bind_param("ss", $username, $hashed);
            if($stmt2->execute()) {
                $success = "Registro exitoso. Puedes iniciar sesión ahora.";
            } else {
                $error = "Error al registrar.";
            }
        }
    }
}
?>

<?php include 'includes/header.php'; ?>
<div class="form-container">
    <h2>Registro</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>
    <form action="" method="POST">
        <input type="text" name="username" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <input type="password" name="password2" placeholder="Repetir Contraseña" required>
        <button type="submit">Registrar</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>