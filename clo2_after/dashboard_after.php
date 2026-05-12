<?php

session_start();
include 'db_after.php';

if(!isset($_SESSION['username'])){
    header("Location: login_after.php");
    exit();
}

$username = $_SESSION['username'];


// HAPUS KOMENTAR (ADMIN SECURE)

if(isset($_GET['delete'])){

    if($username == "admin"){

        $id = intval($_GET['delete']);

        $stmt = $conn->prepare(
        "DELETE FROM comments
        WHERE id=?"
        );

        $stmt->bind_param("i",$id);

        $stmt->execute();

        header(
        "Location: dashboard_after.php"
        );

        exit();
    }
}


// KIRIM KOMENTAR SECURE

if(isset($_POST['submit_comment'])){

    // VALIDASI BUFFER OVERFLOW

    if(strlen($_POST['comment']) > 200){

        echo "<script>
        alert(
        'Komentar maksimal 200 karakter!'
        );
        </script>";

    } else {

        $comment = htmlspecialchars(
        $_POST['comment']
        );

        // PREPARED STATEMENT

        $stmt = $conn->prepare(
        "INSERT INTO comments
        (username, comment)
        VALUES(?,?)"
        );

        $stmt->bind_param(
        "ss",
        $username,
        $comment
        );

        $stmt->execute();
    }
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

<title>Dashboard After Security</title>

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

.warning{
    color:red;
}

</style>

</head>

<body>

<div class="container">

<h1>Dashboard After Security</h1>

<p>
Login sebagai:
<?php echo htmlspecialchars($username); ?>
</p>

<form method="POST">

<textarea
name="comment"
placeholder="Tulis komentar..."
maxlength="200"
required
></textarea>

<p class="warning">
Maksimal 200 karakter
</p>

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
<?php echo htmlspecialchars(
$row['username']
); ?>
</h3>

<p>
<?php echo htmlspecialchars(
$row['comment']
); ?>
</p>

<?php if($username == "admin"){ ?>

<a
class="delete"
href="dashboard_after.php?delete=<?php echo $row['id']; ?>"
>
Hapus
</a>

<?php } ?>

</div>

<?php } ?>

<br>

<a href="logout_after.php">
Logout
</a>

</div>

</body>
</html>
