<?php
$username = $_POST['username'];
$password = $_POST['password'];

if ($username == 'admin' && $password == '123456') {
    echo "Login berhasil";
} else {
    echo "Login gagal";
}
?>