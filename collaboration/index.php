<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../connection/index.php';

$istouch = isset($_SESSION['loged']);
$loged = isset($_SESSION['reqular_user_loged']);

if (!$loged) {
    header('Location: ../Login');
    exit;
}

$select = $conn->prepare("SELECT * FROM news ORDER BY `id` DESC");
$select->execute();
$news = $select->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- https://img.icons8.com/fluency/48/000000/project.png -->
<!-- https://img.icons8.com/external-xnimrodx-lineal-gradient-xnimrodx/64/000000/external-article-marketing-xnimrodx-lineal-gradient-xnimrodx.png -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300&family=Lato:wght@300&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lalezar&family=Lobster&family=Rubik+Iso&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style/index.css">
    <title>Aaron Zeinali - Collaboration</title>
</head>
<body>
    <div class="super-main">
        <header>
            <?php include '../sections/header.php'; ?>
        </header>
        <div class="main">
            <nav>
                    <a href="../home/">
                        <button class="menu" name="home">Home</button>
                    </a>
                    <a href="../articles/">
                        <button class="menu" name="articles">Articles</button>
                    </a>
                    <a href="../projects/">
                        <button class="menu" name="projects">Projects</button>
                    </a>
                    <a href="../collaboration/">
                        <button class="menu menu-active" name="bookingo">collaboration</button>
                    </a>
                
            </nav>
            <hr style="border-top: 0;border-color: rgb(200,200,200,.1);margin-top: 15px">
            <div class="home">
                <?php if ($loged == false) {
                    header('Location: ../Login');
                }?>
            </div>
        </div>
    </div>
</body>
</html>
