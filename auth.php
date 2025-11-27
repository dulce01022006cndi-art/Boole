<?php
require_once 'config/db.php';
session_start();

$error = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $error = "Por favor completa todos los campos.";
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($id,$hashed);

        if($stmt->num_rows===1){
            $stmt->fetch();
            if(password_verify($password,$hashed)){
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                header("Location: index.php");
                exit();
            } else {
                $error = "Contraseña incorrecta.";
            }
        } else {
            $error = "Usuario no encontrado.";
        }
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <h2>Login - Gaming Boole</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <form action="" method="POST">
        <input type="text" name="username" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>
    <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
</div>

<?php include 'includes/footer.php'; ?>