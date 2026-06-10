<?php
include('config.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['add_category']))
{
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);

    $insert = mysqli_query($conn, "INSERT INTO categories(name, type) VALUES('$name', '$type')");

    if($insert)
    {
        $message = "Category added successfully!";
    }
    else
    {
        $message = "Error: " . mysqli_error($conn);
    }
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY type, name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories - Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Expense Tracker</span>
        <div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <h3>Category Management</h3>

    <?php if($message != "") { ?>
        <div class="alert alert-info mt-3">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <div class="card shadow mt-3">
        <div class="card-body">

            <h5>Add New Category</h5>

            <form method="POST" class="row g-3">

                <div class="col-md-6">
                    <label>Category Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Type</label>
                    <select name="type" class="form-control" required>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button name="add_category" class="btn btn-primary w-100">Add</button>
                </div>

            </form>

        </div>
    </div>

    <div class="card shadow mt-4">
        <div class="card-body">

            <h5>All Categories</h5>

            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
                    <tr>
                        <td><?php echo $cat['id']; ?></td>
                        <td><?php echo $cat['name']; ?></td>
                        <td>
                            <?php if($cat['type'] == 'income') { ?>
                                <span class="badge bg-success">Income</span>
                            <?php } else { ?>
                                <span class="badge bg-danger">Expense</span>
                            <?php } ?>
                        </td>
                        <td>
                            <a href="edit_category.php?id=<?php echo $cat['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_category.php?id=<?php echo $cat['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this category?');">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>