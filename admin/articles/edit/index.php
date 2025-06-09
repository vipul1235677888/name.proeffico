<?php 
include '../../../connection/index.php';
$viewkey = $_GET['viewkey'];
$select = $conn->prepare("SELECT * FROM articles WHERE id=?");
$select->bindvalue(1, $viewkey);
$select->execute();
$simple = $select->fetchAll(PDO::FETCH_ASSOC);
if (isset($_POST['sub'])){
    $title = $_POST['title'];
    $time = $_POST['time'];
    $description = $_POST['description'];
    $main = $_POST['main'];
    $insert = $conn->prepare("UPDATE articles SET title=? , time=? , description=? , main=? WHERE id=?");
    $insert->bindvalue(1, $title);
    $insert->bindvalue(2, $time);
    $insert->bindvalue(3, $description);
    $insert->bindvalue(4, $main);
    $viewkey = $_GET['viewkey'];
    $insert->bindvalue(5, $viewkey);
    $insert->execute();
    header('location: ../../../articles/');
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
    <title>Aaron Zeinali - Admin</title>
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
                    <h2>Add new article</h2>
                    <form method="POST">
                        <?php foreach ($simple as $tak): ?>
                        <input type="text" placeholder="Title" name="title" value="<?= $tak['title']; ?>"><br/>
                        <input type="text" placeholder="Time" name="time" value="<?= $tak['time']; ?>"><br/>
                        <script src="//cdn.ckeditor.com/4.16.2/full/ckeditor.js"></script>
                        <textarea name="description" placeholder="Description"><?= $tak['description']; ?></textarea><br/>
                        <textarea name="main" placeholder="Main text" id="editor2" style="height: 500px"><?= $tak['main']; ?></textarea><br/>
                        <script>
                            CKEDITOR.replace( 'editor2' );
                        </script>
                        <input type="submit" class="download" name="sub" value="Submit">
                        <?php endforeach; ?>
                    </form>
            </div>
        </div>
    </div>
</body>
</html>