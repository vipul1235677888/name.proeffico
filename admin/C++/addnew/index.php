<?php 
include '../../../connection/index.php';
if (isset($_GET['sub'])){
    $title = $_GET['title'];
    $time = $_GET['time'];
    $description = $_GET['description'];
    $main = $_GET['main'];
    $insert = $conn->prepare("INSERT INTO articles SET title=? , time=? , description=? , main=?");
    $insert->bindvalue(1, $title);
    $insert->bindvalue(2, $time);
    $insert->bindvalue(3, $description);
    $insert->bindvalue(4, $main);
    $insert->execute();
    header('location: ../../../articles');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" type="text/css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300&family=Lato:wght@300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../../style/faindex.css">
    <title>Aaron Zeinali - Admin - Add C++ article</title>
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
                    <h2>اضافه کردن مقاله جدید سی پلاس پلاس</h2>
                    <form method="GET">
                        <input type="text" placeholder="عنوان" name="title"><br/>
                        <input type="text" placeholder="زمان تقریبی" name="time"><br/>
                        <script src="//cdn.ckeditor.com/4.16.2/full/ckeditor.js"></script>
                        <textarea name="description" placeholder="توضیحات"></textarea><br/>
                        <textarea name="main" placeholder="بخش اصلی" id="editor2" style="height: 500px"></textarea><br/>
                        <script>
                            CKEDITOR.replace( 'editor2' );
                        </script>
                        <input type="submit" class="download" name="sub" value="ثبت">
                    </form>
            </div>
        </div>
    </div>
</body>
</html>