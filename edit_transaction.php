<?php
include('config.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if(!isset($_GET['id']))
{
    header("Location: transactions.php");
    exit();
}

$id = $_GET['id'];

$transaction_query = mysqli_query($conn, "
    SELECT * FROM transactions 
    WHERE id='$id' AND user_id='$user_id'
");

if(mysqli_num_rows($transaction_query) == 0)
{
    header("Location: transactions.php");
    exit();
}

$transaction = mysqli_fetch_assoc($transaction_query);

$categories = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['update']))
{
    $category_id = $_POST['category_id'];
    $amount = $_POST['amount'];
    $type = $_POST['type'];
    $note = mysqli_real_escape_string($conn, $_POST['note']);
    $date = $_POST['transaction_date'];

    $update = mysqli_query($conn, "
        UPDATE transactions 
        SET 
            category_id='$category_id',
            amount='$amount',
            type='$type',
            note='$note',
            transaction_date='$date'
        WHERE id='$id' AND user_id='$user_id'
    ");

    if($update)
    {
        header("Location: transactions.php");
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
    <title>Edit Transaction</title>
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

            <h3>Edit Transaction</h3>

            <?php if($message != "") { ?>
                <div class="alert alert-danger">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Type</label>
                    <select name="type" class="form-control" required>
                        <option value="income" <?php if($transaction['type'] == 'income') echo 'selected'; ?>>Income</option>
                        <option value="expense" <?php if($transaction['type'] == 'expense') echo 'selected'; ?>>Expense</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
                            <option 
                                value="<?php echo $cat['id']; ?>"
                                <?php if($cat['id'] == $transaction['category_id']) echo 'selected'; ?>>
                                <?php echo $cat['name']; ?> - <?php echo $cat['type']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Amount</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="amount" 
                        class="form-control" 
                        value="<?php echo $transaction['amount']; ?>" 
                        required>
                </div>

                <div class="mb-3">
                    <label>Note</label>
                    <input 
                        type="text" 
                        name="note" 
                        class="form-control"
                        value="<?php echo $transaction['note']; ?>">
                </div>

                <div class="mb-3">
                    <label>Date</label>
                    <input 
                        type="date" 
                        name="transaction_date" 
                        class="form-control"
                        value="<?php echo $transaction['transaction_date']; ?>"
                        required>
                </div>

                <button name="update" class="btn btn-primary">Update Transaction</button>
                <a href="transactions.php" class="btn btn-secondary">Cancel</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>