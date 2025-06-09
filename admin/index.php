<?php 
session_start();
$username = 'aaronzeinali';
$password = 'p.Z.82.03';
if (isset($_GET['submit'])){
    $user = $_GET['username'];
    $pass = $_GET['password'];
    if ($user == $username and $pass == $password){
        $_SESSION['loged'] = true;
        header('Location: ../');
    }
    else header('Location: ../');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aaron Zeinali - Admin</title>
    <style>
        html, body {
            background-color: #01243a;
        }
        form{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            width: 400px;
            height: 200px;
            font-family: Arial, Helvetica, sans-serif;
            color: white;
        }
        input{
            font-size: 15px;
            padding: 12px;
            text-ident: 5px;
            margin: 5px;
            width: 70%;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #0D1117;
            border: none;
            color: white;
            border-radius: 7px;
        }
        input[type=submit]{
            cursor: pointer;
            transition: .3s;
        }
        input[type=submit]:hover{
            background-color: white;
            color: #0D1117;
        }
    </style>
</head>
<body>
    <form method="get">
        <h2>Welcome</h2>
        <input type="text" name="username" placeholder="Username"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <input type="submit" name="submit" value="login">
        <br><br><br>
        <a href="../" style="color: white;font-size: 12px;">Back to main page</a>
    </form>
</body>
</html>