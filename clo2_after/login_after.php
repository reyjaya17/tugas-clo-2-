<?php

session_start();
include 'db_after.php';

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // BUFFER OVERFLOW PREVENTION
    if(strlen($username) > 20 || strlen($password) > 20){

        echo "<script>
        alert('Maksimal 20 karakter!');
        window.location='login_after.php';
        </script>";

        exit();
    }

    // SQL INJECTION PREVENTION
    $stmt = $conn->prepare(
    "SELECT * FROM users
    WHERE username=?"
    );

    $stmt->bind_param("s",$username);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        // PASSWORD HASH CHECK
        if(password_verify(
            $password,
            $user['password']
        )){

            $_SESSION['username']
            = $user['username'];

            header(
            "Location: dashboard_after.php"
            );

            exit();

        } else {

            echo "<script>
            alert('Password salah');
            </script>";
        }

    } else {

        echo "<script>
        alert('User tidak ditemukan');
        </script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login After Security</title>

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

.warning{
    color:red;
    font-size:14px;
    display:none;
}

a{
    color:#4cafef;
    text-decoration:none;
}

.link{
    margin-top:15px;
    text-align:center;
}

</style>

</head>

<body>

<div class="container">

<h1>Login After Security</h1>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
maxlength="20"
required
oninput="checkLength(this)"
>

<input
type="password"
name="password"
placeholder="Password"
maxlength="20"
required
oninput="checkLength(this)"
>

<p
id="warning"
class="warning"
>
Maksimal 20 karakter!
</p>

<button
type="submit"
name="login"
>
Login
</button>

</form>

<div class="link">

<br>

<a href="register_after.php">
Register
</a>

|

<a href="index.php">
Kembali
</a>

</div>

</div>

<script>

function checkLength(input){

    let warning =
    document.getElementById(
    'warning'
    );

    if(input.value.length >= 20){

        warning.style.display =
        "block";

    } else {

        warning.style.display =
        "none";
    }
}

</script>

</body>
</html>
