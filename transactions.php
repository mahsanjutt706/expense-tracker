<?php
include('config.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$search = "";
$type_filter = "";

$where = "WHERE transactions.user_id='$user_id'";

if(isset($_GET['search']) && $_GET['search'] != "")
{
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND (
        transactions.note LIKE '%$search%' 
        OR categories.name LIKE '%$search%' 
        OR transactions.type LIKE '%$search%'
    )";
}

if(isset($_GET['type']) && $_GET['type'] != "")
{
    $type_filter = mysqli_real_escape_string($conn, $_GET['type']);
    $where .= " AND transactions.type='$type_filter'";
}

$query = mysqli_query($conn, "
    SELECT transactions.*, categories.name AS category_name
    FROM transactions
    JOIN categories ON transactions.category_id = categories.id
    $where
    ORDER BY transactions.transaction_date DESC
");

$count_query = mysqli_query($conn, "
    SELECT COUNT(*) AS total_records
    FROM transactions
    JOIN categories ON transactions.category_id = categories.id
    $where
");

$count_data = mysqli_fetch_assoc($count_query);
$total_records = $count_data['total_records'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transactions - Expense Tracker</title>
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

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Transaction History</h3>
        <div>
            <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
            <a href="add_transaction.php" class="btn btn-primary">Add Transaction</a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">

            <form method="GET" class="row g-3">

                <div class="col-md-6">
                    <label>Search</label>
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control" 
                        placeholder="Search by note, category, or type"
                        value="<?php echo $search; ?>">
                </div>

                <div class="col-md-4">
                    <label>Type</label>
                    <select name="type" class="form-control">
                        <option value="">All</option>
                        <option value="income" <?php if($type_filter == "income") echo "selected"; ?>>Income</option>
                        <option value="expense" <?php if($type_filter == "expense") echo "selected"; ?>>Expense</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-dark w-100">Filter</button>
                </div>

            </form>

            <div class="mt-3">
                <a href="transactions.php" class="btn btn-outline-secondary btn-sm">Reset Filters</a>
            </div>

        </div>
    </div>

    <div class="alert alert-info">
        Total Records Found: <?php echo $total_records; ?>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Note</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(mysqli_num_rows($query) > 0) { ?>
                        <?php while($row = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?php echo $row['transaction_date']; ?></td>
                            <td>
                                <?php if($row['type'] == 'income') { ?>
                                    <span class="badge bg-success">Income</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Expense</span>
                                <?php } ?>
                            </td>
                            <td><?php echo $row['category_name']; ?></td>
                            <td>Rs. <?php echo $row['amount']; ?></td>
                            <td><?php echo $row['note']; ?></td>
                            <td>
                                <a href="edit_transaction.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_transaction.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this transaction?');">Delete</a>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                No transactions found.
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