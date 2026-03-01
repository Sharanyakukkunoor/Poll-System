<?php
include 'db.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $query = "SELECT * FROM userss WHERE email='$email' AND password='$password'";
    $result = $conn->query($query);
    if($result->num_rows > 0){
        $_SESSION['user'] = $email;
        header("Location: dashboard.php");
    } else {
        echo "Invalid credentials!";
    }
}
?>

<h2>Login</h2>
<form method="POST">
    Email:<br>
    <input type="email" name="email" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button name="login">Login</button>
</form>