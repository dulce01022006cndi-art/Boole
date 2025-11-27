<?php
session_start();
require_once 'config/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username']);
    if(empty($username)){
        $error = "El nombre de usuario no puede estar vacío.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
        $stmt->bind_param("si", $username, $_SESSION['user_id']);
        if($stmt->execute()){
            $_SESSION['username'] = $username;
            $success = "Usuario actualizado correctamente.";
        } else {
            $error = "Error al actualizar el usuario.";
        }
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <h2>Perfil de <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>
    <form action="" method="POST">
        <input type="text" name="username" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" required>
        <button type="submit">Actualizar</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>