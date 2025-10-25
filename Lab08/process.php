<?php
session_start();
$username = $_POST['username'];
$password = $_POST['password'];

$usr = "tuankhoi";
$pass = "105709548";

if ($username == $usr && $password == $pass) {
    $_SESSION['user'] = $username;
    header('Location: welcome.php');
 } else {
    echo "<p>Invalid login. <a href='login.html'>Try again</a></p>";
}
?>