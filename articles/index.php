<?php 
include '../connection/index.php';
session_start();
$istouch = isset($_SESSION['loged']);
$select = $conn->prepare("SELECT * FROM articles");
$select->execute();
$article = $select->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300&family=Lato:wght@300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style/index.css">
    <title>Aaron Zeinali - Articles</title>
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
                        <button class="menu menu-active" name="articles">Articles</button>
                    </a>
                    <a href="../projects/">
                        <button class="menu" name="projects">Projects</button>
                    </a>
                    <a href="../collaboration/">
                        <button class="menu" name="bookingo">collaboration</button>
                    </a>
                
            </nav>
            <hr style="border-top: 0;border-color: rgb(200,200,200,.1);margin-top: 15px">
            <div class="home">
                    <span class="top">
                        <h3>Recent Articles</h3>
                        <?php 
                            if ($istouch){
                        ?>
                        <a href="../admin/articles/addnew">
                            <button class="add">Add new article</button>
                        </a>
                        <?php }; ?>
                    </span>
                    <?php foreach ($article as $simple): ?>
                        <div class="news">
                            <div style="margin: 15px">
                                <?php 
                                if ($istouch){
                                ?>
                                <span class="bzn">
                                    <a href="../admin/articles/edit/index.php?viewkey=<?= $simple['id']; ?>">
                                        <button class="edit">Edit</button>
                                    </a>
                                    <a href="../admin/articles/delete/index.php?viewkey=<?= $simple['id']; ?>">
                                        <button class="delete">Delete</button>
                                    </a>
                                </span>
                                <?php }; ?>
                                <h3><a style="color: #9b22e6">●</a> <?= $simple['title']; ?></h3>
                                <p style="font-size: 12px;"><?= $simple['time'] ?> minutes &nbsp;&nbsp;&nbsp;&nbsp; Written by Aaron Zeinali</p>
                                <p style="text-align: justify;">
                                    <?= $simple['description'] ?> 
                                </p>
                                <button class="signup">Read more</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            
        </div>
    </div>
</body>
</html>