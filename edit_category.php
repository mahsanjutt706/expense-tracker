<?php
include('config.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id']))
{
    header("Location: categories.php");
    exit();
}

$id = $_GET['id'];
$message = "";

$query = mysqli_query($conn, "SELECT * FROM categories WHERE id='$id'");

if(mysqli_num_rows($query) == 0)
{
    header("Location: categories.php");
    exit();
}

$category = mysqli_fetch_assoc($query);

if(isset($_POST['update_category']))
{
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);

    $update = mysqli_query($conn, "
        UPDATE categories 
        SET name='$name', type='$type'
        WHERE id='$id'
    ");

    if($update)
    {
        header("Location: categories.php");
        exit();
    }
    else
    {
        $message = "Update failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Category - Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Expense Tracker</span>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">

            <h3>Edit Category</h3>

            <?php if($message != "") { ?>
                <div class="alert alert-danger">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Category Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $category['name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Type</label>
                    <select name="type" class="form-control" required>
                        <option value="income" <?php if($category['type'] == 'income') echo 'selected'; ?>>Income</option>
                        <option value="expense" <?php if($category['type'] == 'expense') echo 'selected'; ?>>Expense</option>
                    </select>
                </div>

                <button name="update_category" class="btn btn-primary">Update Category</button>
                <a href="categories.php" class="btn btn-secondary">Cancel</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>