<?php
include('config.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    mysqli_query($conn, "DELETE FROM transactions WHERE id='$id' AND user_id='$user_id'");
}

header("Location: transactions.php");
exit();
?>