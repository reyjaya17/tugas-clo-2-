<?php

session_start();
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];


// HAPUS KOMENTAR (ADMIN)

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query(
    $conn,
    "DELETE FROM comments
    WHERE id=$id"
    );

    header("Location: dashboard.php");

    exit();
}


// KIRIM KOMENTAR

if(isset($_POST['submit_comment'])){

    // Simulasi Buffer Overflow
    if(strlen($_POST['comment']) > 200){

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
        Comment exceeded memory buffer limit.
        </p>

        <br>

        <a href='dashboard.php'>
        Kembali
        </a>

        </div>

        </body>

        </html>

        ";

        exit();
    }

    $comment = mysqli_real_escape_string(
    $conn,
    $_POST['comment']
    );

    $query = "INSERT INTO comments
    (username, comment)
    VALUES('$username', '$comment')";

    mysqli_query($conn,$query);
}


// AMBIL KOMENTAR

$result = mysqli_query(
$conn,
"SELECT * FROM comments
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Before Security</title>

<style>

body{
    font-family:Arial;
    background:#1e1e2f;
    color:white;
}

.container{
    width:600px;
    margin:50px auto;
    background:#2a2a40;
    padding:30px;
    border-radius:10px;
}

textarea{
    width:100%;
    height:120px;
    padding:10px;
    margin-top:10px;
}

button{
    width:100%;
    padding:10px;
    background:#4cafef;
    border:none;
    color:white;
    margin-top:10px;
    cursor:pointer;
}

button:hover{
    background:#2196f3;
}

.comment-box{
    background:#3a3a5a;
    padding:15px;
    margin-top:15px;
    border-radius:5px;
}

a{
    color:#4cafef;
    text-decoration:none;
}

.delete{
    color:red;
}

</style>

</head>

<body>

<div class="container">

<h1>Dashboard Before Security</h1>

<p>
Login sebagai:
<?php echo $username; ?>
</p>

<form method="POST">

<textarea
name="comment"
placeholder="Tulis komentar..."
required
></textarea>

<button
type="submit"
name="submit_comment"
>
Kirim Komentar
</button>

</form>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="comment-box">

<h3>
<?php echo $row['username']; ?>
</h3>

<p>
<?php echo $row['comment']; ?>
</p>

<?php if($username == "admin"){ ?>

<a
class="delete"
href="dashboard.php?delete=<?php echo $row['id']; ?>"
>
Hapus
</a>

<?php } ?>

</div>

<?php } ?>

<br>

<a href="logout.php">
Logout
</a>

</div>

</body>
</html>
