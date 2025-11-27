<?php
require_once 'config/db.php';
session_start();

// Crear post si se envía el formulario
if(isset($_POST['post']) && isset($_SESSION['user_id'])){
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];
    $image_name = null;

    // Subida de imagen
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid() . '.' . $ext;
        $target = 'assets/images/' . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    if($title && $content){
        $stmt = $conn->prepare("INSERT INTO posts (user_id,title,content,image,created_at) VALUES (?,?,?,?,NOW())");
        $stmt->bind_param("isss", $user_id,$title,$content,$image_name);
        $stmt->execute();
        header("Refresh:0");
    }
}

// Obtener posts
$result = $conn->query("SELECT posts.id, posts.title, posts.content, posts.image, posts.created_at, users.username 
                        FROM posts JOIN users ON posts.user_id = users.id
                        ORDER BY posts.created_at DESC");
$posts = [];
if($result){
    while($row = $result->fetch_assoc()){
        $posts[] = $row;
    }
}

include 'includes/header.php';
?>

<div class="posts-container">
    <h2>Publicaciones de Gaming Boole</h2>

    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="form-container">
        <h3>Crear publicación</h3>
        <form action="index.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Título" required>
            <textarea name="content" placeholder="Contenido" rows="4" required></textarea>
            <input type="file" name="image" accept="image/*">
            <button type="submit" name="post">Publicar</button>
        </form>
    </div>
    <?php endif; ?>

    <?php
    if(empty($posts)){
        echo "<p>No hay publicaciones aún.</p>";
    } else {
        foreach($posts as $post){
            echo "<div class='post'>";
            echo "<h3>".htmlspecialchars($post['title'])."</h3>";
            echo "<p>".nl2br(htmlspecialchars($post['content']))."</p>";
            if(!empty($post['image'])){
                echo '<img src="assets/images/'.htmlspecialchars($post['image']).'" class="post-image" alt="Imagen del post">';
            }
            echo "<small>Por ".htmlspecialchars($post['username'])." el ".$post['created_at']."</small>";
            echo "</div>";
        }
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>