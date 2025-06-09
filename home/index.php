<?php 
include '../connection/index.php';
session_start();
$istouch = isset($_SESSION['loged']);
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
    <title>Aaron Zeinali - Home</title>
</head>
<body>
    <div class="super-main">
        <header>
            <?php include '../sections/header.php'; ?>
        </header>
        <div class="main">
            <nav>
                    <a href="../home/">
                        <button class="menu menu-active" name="home">Home</button>
                    </a>
                    <a href="../articles/">
                        <button class="menu" name="articles">Articles</button>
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
                <div class="news">
                    <p style="margin: 15px;font-family: 'Lobster', cursive;font-size: 18px;">
                    hey buddy, this is Aaron and i'm here to welcome you came to my personal blog:)
                    <br>
                    You can reach my articles and projects here and i hope to be enjoyable and being
                    useful for you!
                    <br>
                    Have a good time darling...
                    </p>
                </div>
                <fieldset class="fnew">
                    <legend>New</legend>
                    <p>
                        A new directory has been created for C++ and you can use it to
                        access persian articles related to C++ was used in my YouTube channel <a href="../C++">here...</a>
                    </p>
                </fieldset>
                    <span class="top">
                        <h3>Recent stories</h3>
                        <?php 
                            if ($istouch){
                        ?>
                        <a href="../admin/home/addstory/">
                            <button class="add">Add story</button>
                        </a>
                        <?php }; ?>
                    </span>
                <?php foreach($news as $new): ?>    
                <div class="news">
                    <span style="display: flex;align-items: center;margin: 0 10px">
                        <img 
                        <?php 
                        $art = 'https://img.icons8.com/external-xnimrodx-lineal-gradient-xnimrodx/64/000000/external-article-marketing-xnimrodx-lineal-gradient-xnimrodx.png';
                        $pro = 'https://img.icons8.com/fluency/48/000000/project.png';
                        ?>
                        src="<?php 
                        if ($new['category'] == 'article'){
                            echo $art;
                        }
                        elseif ($new['category'] == 'project'){
                            echo $pro;
                        }
                        ?>"
                        style="width: 22px;height: 22px;margin-right: 5px"
                        />
                        <h4>
                            New <?= $new['category'] ?> has been published!
                            <a href="<?= $new['link'] ?>" style="text-decoration: underline;"><?= $new['title'] ?></a>
                        </h4>
                    </span>
                    <p style="margin: 0 10px">
                        <?= $new['description']; ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>