<?php
include('config.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$message = "";
$user_id = $_SESSION['user_id'];

$categories = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['add']))
{
    $category_id = $_POST['category_id'];
    $amount = $_POST['amount'];
    $type = $_POST['type'];
    $note = mysqli_real_escape_string($conn, $_POST['note']);
    $date = $_POST['transaction_date'];

    $insert = mysqli_query($conn, "INSERT INTO transactions(user_id, category_id, amount, type, note, transaction_date)
    VALUES('$user_id', '$category_id', '$amount', '$type', '$note', '$date')");

    if($insert)
    {
        $message = "Transaction added successfully!";
    }
    else
    {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body">

            <h3>Add Transaction</h3>

            <?php if($message != "") { ?>
                <div class="alert alert-info">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Type</label>
                    <select name="type" class="form-control" required>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
                            <option value="<?php echo $cat['id']; ?>">
                                <?php echo $cat['name']; ?> - <?php echo $cat['type']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Amount</label>
                    <input type="number" step="0.01" name="amount" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Note</label>
                    <input type="text" name="note" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Date</label>
                    <input type="date" name="transaction_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <button name="add" class="btn btn-primary">Add Transaction</button>
                <a href="dashboard.php" class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>