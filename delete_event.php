<?php
include 'db_connect.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $conn->query("DELETE FROM events WHERE id=$id");
    header("Location: index.php");
    exit();
}
?>
