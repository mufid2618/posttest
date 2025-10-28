<?php

$name = $_POST['username'];
$password = $_POST['password'];

if ($name == 'admin'|| $password == 'admin') {
    setcookie("admin", "admin...", time()+5,"/");   
    header("Location: index.php");
    exit;
}else{
    echo "Login gagal";
}

?>