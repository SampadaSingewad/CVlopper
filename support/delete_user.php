<?php
include '../includes/connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM user_registration WHERE id=$id";
    mysqli_query($connection, $query);
}
header("Location: user_list.php");
?>
