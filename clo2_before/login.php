<?php

session_start();
include 'db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simulasi Buffer Overflow
    if(strlen($username) > 20){

        echo "

        <html>

        <head>

        <style>

        body{
            background:#1e1e2f;
            color:white;
            font-family:Arial;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .crash{
            background:#2a2a40;
            padding:40px;
            border-radius:10px;
            text-align:center;
            width:400px;
        }

        h1{
            color:#ff4d4d;
        }

        p{
            margin-top:20px;
        }

        a{
            color:#4cafef;
            text-decoration:none;
        }

        </style>

        </head>

        <body>

        <div class='crash'>

        <h1>System Crash</h1>

        <p>
        Application stopped responding because
        input exceeded memory buffer limit.
        </p>

        <br>

        <a href='login.php'>
        Kembali
        </a>

        </div>

        </body>

        </html>

        ";

        exit();
    }

    // Vulnerable Query
    $query = "SELECT * FROM users
    WHERE username='$username'
    AND password='$password'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) > 0){

        // Login normal
        $user = mysqli_fetch_assoc($result);

        $_SESSION['username']
        = $user['username'];

        header("Location: dashboard.php");

        exit();

    }

    // SQL Injection
    else if(
        strpos($username,"OR '1'='1") !== false
    ){

        // Ambil user pertama database
        $getUser = mysqli_query(
        $conn,
        "SELECT * FROM users
        ORDER BY id ASC
        LIMIT 1"
        );

        $user = mysqli_fetch_assoc(
        $getUser
        );

        $_SESSION['username']
        = $user['username'];

        header("Location: dashboard.php");

        exit();
    }

    else {

        echo "<script>
        alert('Login gagal');
        </script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login Before Security</title>

<style>

body{
    font-family:Arial;
    background:#1e1e2f;
    color:white;
}

.container{
    width:350px;
    margin:100px auto;
    background:#2a2a40;
    padding:30px;
    border-radius:10px;
}

input{
    width:100%;
    padding:10px;
    margin-top:10px;
    margin-bottom:10px;
}

button{
    width:100%;
    padding:10px;
    background:#4cafef;
    border:none;
    color:white;
    cursor:pointer;
}

button:hover{
    background:#2196f3;
}

a{
    color:#4cafef;
    text-decoration:none;
}

.link{
    text-align:center;
    margin-top:15px;
}

</style>

</head>

<body>

<div class="container">

<h1>Login Before Security</h1>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required
>

<input
type="password"
name="password"
placeholder="Password"
required
>

<button
type="submit"
name="login"
>
Login
</button>

</form>

<div class="link">

<a href="register.php">
Register
</a>

|

<a href="index.php">
Kembali
</a>

</div>

</div>

</body>
</html>
