<?php
include 'db.php';

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "INSERT INTO users(username,password)
              VALUES('$username','$password')";

    mysqli_query($conn,$query);

    echo "<script>alert('Register berhasil');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <style>

    body{
        font-family: Arial;
        background: #1e1e2f;
        color: white;
    }

    .container{
        width: 400px;
        margin: 100px auto;
        background: #2a2a40;
        padding: 30px;
        border-radius: 10px;
    }

    h1{
        text-align: center;
    }

    input{
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 15px;
        border: none;
        border-radius: 5px;
    }

    button{
        width: 100%;
        padding: 12px;
        background: #4cafef;
        border: none;
        color: white;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover{
        background: #2196f3;
    }

    a{
        color: #4cafef;
        text-decoration: none;
    }

    </style>

</head>
<body>

<div class="container">

<h1>Register</h1>

<form method="POST">

Username:
<input type="text" name="username">

Password:
<input type="password" name="password">

<button type="submit" name="register">
Register
</button>

</form>

<br>

<a href="index.php">Kembali</a>

</div>

</body>
</html>
