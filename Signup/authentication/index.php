<?php 
include '../../connection/index.php';
session_start();
$loged = isset($_SESSION['reqular_user_loged']);
if($loged){
    header('Location: ../../collaboration');
}

function clean($input) {
    $search = array(
      '@<script[^>]*?>.*?</script>@si',   // Javascript tag
      '@<[\/\!]*?[^<>]*?>@si',            // HTML tags
      '@<style[^>]*?>.*?</style>@siU',    // Style tags
      '@<![\s\S]*?--[ \t\n\r]*>@'         // Multi-line
    );

    $output = preg_replace($search, '', $input);
    return $output;
}
$vc = $_SESSION['vc'];
if (isset($_GET['sub'])){
    $authcode = $_GET['authcode'];
    if ($authcode == $vc){
        $name = $_SESSION['cname'];
        $email = $_SESSION['email'];
        $hashed_password = $_SESSION['cpass'];
        $insert = $conn->prepare("INSERT INTO users SET name=? , email=? , password=?");
        $insert->bindvalue(1, $name);
        $insert->bindvalue(2, $email);
        $insert->bindvalue(3, $hashed_password);
        $insert->execute();
        $_SESSION['reqular_user_loged'] = true;
        header('location: ../../success_registration');
    }else{
        $wrongpass = true;
    }
}

$isit = isset($wrongpass);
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
    <link rel="stylesheet" href="../../style/index.css">
    <title>Aaron Zeinali - Login</title>
</head>
<body>
    <div class="super-main">
        <header>
        <div class="personal">
                <h1>Aaron Zeinali</h1>
                <h5>Software Engineer & full stack web developer</h5>
                <div>
                    <img src="../../pics/aron2.png" alt="aaron zeinali, aron zeinail, zeinali, aron, aaron">
                </div>
                <br>
                <p style="text-align: center">Keep in touch</p>
                <span class="contact">
                    <a href="#">
                        <img src="../../pics/instagram.png">
                    </a>
                    <a href="#">
                        <img src="../../pics/telegram.png">
                    </a>
                    <a href="#">
                        <img src="../../pics/whatsapp.png">
                    </a>
                    <a href="#">
                        <img src="../../pics/github.png">
                    </a>
                </span>
            </div>
        </header>
        <div class="main">
            <div class="home">
                <form method="get" class="login" style="margin-top: 200px">
                    <h3>Verfication code has been sent to your email</h2>
                    <input type="text" name="authcode" placeholder="Enter code">
                    <?php if ($isit) echo '<p style="color: red">Code was wrong!</p>'; ?>
                    <input type="submit" name="sub" value="Confirm Email" class="download">
                </form>
            </div>
        </div>
    </div>
</body>
</html>