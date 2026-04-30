<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kontak</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<header class="header">
    <div class="container nav">
        <h1>Nazril.</h1>
        <div>
            <a href="index.php">Home</a>
            <a href="page2.php" class="active">Kontak</a>
            <a href="login.php" class="btn">Login</a>
        </div>
    </div>
</header>

<section class="section">
    <div class="container contact-box">

        <div class="contact-left">
            <h2>Let’s Talk 🚀</h2>
            <p>Punya ide project atau ingin kolaborasi? Hubungi saya.</p>

            <div class="contact-info">
                <p>Email: serieshidayat@gmail.com</p>
                <p>Location: Mataram</p>
            </div>
        </div>

        <form class="contact-form" action="proses.php" method="post">
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="tel" name="no_hp" placeholder="No. HP" required>
            <input type="text" name="alamat" placeholder="Alamat" required>
            <textarea name="pesan" placeholder="Pesan..." required></textarea>
            <button type="submit">Kirim Pesan</button>
        </form>

    </div>
</section>

</body>
</html>