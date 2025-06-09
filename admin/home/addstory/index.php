<?php 
include '../../../connection/index.php';
if (isset($_GET['sub'])){
    $title = $_GET['title'];
    $category = $_GET['category'];
    $description = $_GET['description'];
    $link = $_GET['link'];
    $insert = $conn->prepare("INSERT INTO news SET title=? , category=? , description=? , link=?");
    $insert->bindvalue(1, $title);
    $insert->bindvalue(2, $category);
    $insert->bindvalue(3, $description);
    $insert->bindvalue(4, $link);
    $insert->execute();
    header('location: ../../../home');
}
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
    <link rel="stylesheet" href="../../../style/index.css">
    <title>Aaron Zeinali - Admin - Add story</title>
</head>
<body>
    <div class="super-main">
        <header>
            <div class="personal">
                <h1>Aaron Zeinali</h1>
                <h5>Software Engineer & full stack web developer</h5>
                <div>
                    <img src="../../../pics/aron2.png" alt="aaron zeinali, aron zeinail, zeinali, aron, aaron">
                </div>
                <br>
                <p style="text-align: center">Keep in touch</p>
                <span class="contact">
                    <a href="#">
                        <img src="../../../pics/instagram.png">
                    </a>
                    <a href="#">
                        <img src="../../../pics/telegram.png">
                    </a>
                    <a href="#">
                        <img src="../../../pics/whatsapp.png">
                    </a>
                    <a href="#">
                        <img src="../../../pics/github.png">
                    </a>
                </span>
            </div>
        </header>
        <div class="main">
            <div class="home">
                    <h2>Add story</h2>
                    <form method="GET">
                        <select name="category">
                            <option>Select a category</option>
                            <option value="article">Article</option>
                            <option value="project">Project</option>
                            <option value="stoty">Story</option>
                        </select>
                        <input type="text" placeholder="Title" name="title"><br/>
                        <input type="text" placeholder="Link" name="link"><br/>
                        <script src="//cdn.ckeditor.com/4.16.2/full/ckeditor.js"></script>
                        <textarea name="description" placeholder="Description"></textarea><br/>
                        <input type="submit" class="download" name="sub" value="Submit">
                    </form>
            </div>
        </div>
    </div>
</body>
</html>