<?php 
include '../connection/index.php';
session_start();
$loged = isset($_SESSION['reqular_user_loged']);
if($loged){
    header('Location: ../collaboration');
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

if (isset($_GET['sub'])){
    $name = $_GET['name'];
    $email = clean($_GET['email']);
    $password = clean($_GET['password']);
    $password2 = clean($_GET['password2']);
    if ($password != $password2){
        $wrongpass = true;
    }else{
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $_SESSION['email'] = $email;
        $_SESSION['cname'] = $name;
        $_SESSION['cpass'] = $password;
        header('Location: ../authentication');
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
                    <h2>Sign up</h2>
                    <input type="text" name="name" placeholder="Nickname" value="<?php if ($isit) echo $name; ?>">
                    <input type="email" name="email" placeholder="Email" value="<?php if ($isit) echo $email; ?>">
                    <input type="password" name="password" placeholder="Password">
                    <input type="password" name="password2" placeholder="Confirm password">
                    <?php if ($isit) echo '<p style="color: red">Passwords are not matched!</p>'; ?>
                    <input type="submit" name="sub" value="Sign up" class="download">
                    <br/><br/>
                    <a href="../Login" id="ac">Already have account?</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>