<?php
session_start();
$conn = mysqli_connect("localhost","root","","db_portofolio");

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $cek = mysqli_query($conn,"SELECT * FROM admin 
    WHERE username='$u' AND password='$p'");

    if(mysqli_num_rows($cek)>0){
        $_SESSION['login']=true;
        header("Location: admin.php");
    } else {
        $error="Username / Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<header class="header">
    <div class="container nav">
        <h1>Nazril.</h1>
        <div>
            <a href="index.php">Home</a>
            <a href="page2.php">Kontak</a>
            <a href="login.php" class="active" class="btn">Login</a>
        </div>
    </div>
</header>

<section class="section center">
    <div class="container">

        <h2 class="title1">Login Admin</h2>
        <p class="desc1">Masuk untuk melihat pesan dari user</p>

        <form method="POST" class="contact-form small">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>
        </form>

        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    </div>
</section>

</body>
</html>