<?php
include 'connection.php';
$id = $_GET['id']; 
$query = "SELECT * from contact where id = '$id'"; 
$data = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($data);
?>