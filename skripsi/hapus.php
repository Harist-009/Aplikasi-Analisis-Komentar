<?php
include 'config.php';
$id = $_GET['id'];
$conn->query("DELETE FROM komentar WHERE id=$id");
header("Location: index.php");
exit;
?>
