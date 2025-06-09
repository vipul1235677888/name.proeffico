<?php 
include '../connection/index.php';
session_start();
$istouch = isset($_SESSION['loged']);
$select = $conn->prepare("SELECT * FROM cpp");
$select->execute();
$article = $select->fetchAll(PDO::FETCH_ASSOC);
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
    <link rel="stylesheet" href="../style/faindex.css">
    <title>Aaron Zeinali - C++</title>
</head>
<body>
    <div class="super-main">
        <header>
            <?php include '../sections/header.php'; ?>
        </header>
        <div class="main">
            <nav>
                
                    <a href="../home/">
                        <button class="menu" name="home">برگشت</button>
                    </a>
                    <a href="../articles/">
                        <button class="menu menu-active" name="articles">++C</button>
                    </a>
                
            </nav>
            <hr style="border-top: 0;border-color: rgb(200,200,200,.1);margin-top: 15px">
            <div class="home">
                    <span class="top">
                        <h3>مقالات اخیر</h3>
                        <?php 
                            if ($istouch){
                        ?>
                        <a href="../admin/C++/addnew">
                            <button class="add">اضافه کردن مقاله جدید</button>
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
                                        <button class="edit">ویرایش</button>
                                    </a>
                                    <a href="../admin/articles/delete/index.php?viewkey=<?= $simple['id']; ?>">
                                        <button class="delete">حذف</button>
                                    </a>
                                </span>
                                <?php }; ?>
                                <h3><a style="color: #9b22e6">●</a> <?= $simple['title']; ?></h3>
                                <p style="font-size: 12px;">مدت زمان مطالعه: <?= $simple['time'] ?> دقیقه &nbsp;&nbsp;&nbsp;&nbsp; نویسنده: آرون زینعلی</p>
                                <p style="text-align: justify;font-size: 15px;">
                                    <?= $simple['description'] ?> 
                                </p>
                                <button class="signup">بیشتر بخوانید</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            
        </div>
    </div>
</body>
</html>