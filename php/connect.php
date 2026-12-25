<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'domo_db');
if (!$conn) {
    die ('Ошибка подключения');
}
?>