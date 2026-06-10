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

    $check = mysqli_query($conn, "SELECT * FROM transactions WHERE category_id='$id'");

    if(mysqli_num_rows($check) == 0)
    {
        mysqli_query($conn, "DELETE FROM categories WHERE id='$id'");
    }
}

header("Location: categories.php");
exit();
?>