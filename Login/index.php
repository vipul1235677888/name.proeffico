<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../connection/index.php';

$istouch = isset($_SESSION['loged']);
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

if (isset($_GET['sub'])){
    $email = clean($_GET['email']);
    $password = clean($_GET['password']);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $result = $conn->prepare("SELECT `name`, `email`, `password` FROM `users` WHERE email=? AND password=?");
    $result->bindValue(1,$username);
    $result->bindValue(2,$hashed_password);
    $result->execute();
    $users = $result->fetchAll(PDO::FETCH_ASSOC);
    if($result->rowCount() >= 1){
        foreach($users as $user):
        $_SESSION['cname'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        endforeach;
        $_SESSION['reqular_user_loged'] = true;
        header('location: ../collaboration');
    }
}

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
    <title>Aaron Zeinali - Login</title>
</head>
<body>
    <div class="super-main">
        <header>
            <?php include '../sections/header.php'; ?>
        </header>
        <div class="main">
            <div class="home">
                <form method="get" class="login">
                    <h3>You need to login to access all features</h3>
                    <input type="email" name="email" placeholder="Email">
                    <input type="password" name="password" placeholder="Password">
                    <input type="submit" value="Login" class="download">
                    <br/><br/>
                    <a href="../signup" id="ac">Don't have account yet?</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
