<?php
include('config.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$month = date('m');
$year = date('Y');

if(isset($_GET['month']) && isset($_GET['year']))
{
    $month = $_GET['month'];
    $year = $_GET['year'];
}

$income_query = mysqli_query($conn, "
    SELECT SUM(amount) AS total_income 
    FROM transactions 
    WHERE user_id='$user_id' 
    AND type='income'
    AND MONTH(transaction_date)='$month'
    AND YEAR(transaction_date)='$year'
");

$income_data = mysqli_fetch_assoc($income_query);
$total_income = $income_data['total_income'] ?? 0;

$expense_query = mysqli_query($conn, "
    SELECT SUM(amount) AS total_expense 
    FROM transactions 
    WHERE user_id='$user_id' 
    AND type='expense'
    AND MONTH(transaction_date)='$month'
    AND YEAR(transaction_date)='$year'
");

$expense_data = mysqli_fetch_assoc($expense_query);
$total_expense = $expense_data['total_expense'] ?? 0;

$balance = $total_income - $total_expense;

$transactions = mysqli_query($conn, "
    SELECT transactions.*, categories.name AS category_name
    FROM transactions
    JOIN categories ON transactions.category_id = categories.id
    WHERE transactions.user_id='$user_id'
    AND MONTH(transactions.transaction_date)='$month'
    AND YEAR(transactions.transaction_date)='$year'
    ORDER BY transactions.transaction_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monthly Report - Expense Tracker</title>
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

    <div class="d-flex justify-content-between align-items-center">
        <h3>Monthly Report</h3>

        <a href="export_csv.php?month=<?php echo $month; ?>&year=<?php echo $year; ?>" class="btn btn-success">
            Export CSV
        </a>
    </div>

    <div class="card shadow mt-3">
        <div class="card-body">

            <form method="GET" class="row g-3">

                <div class="col-md-5">
                    <label>Month</label>
                    <select name="month" class="form-control">
                        <?php for($m = 1; $m <= 12; $m++) { ?>
                            <option value="<?php echo $m; ?>" <?php if($month == $m) echo "selected"; ?>>
                                <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-5">
                    <label>Year</label>
                    <select name="year" class="form-control">
                        <?php for($y = 2024; $y <= date('Y'); $y++) { ?>
                            <option value="<?php echo $y; ?>" <?php if($year == $y) echo "selected"; ?>>
                                <?php echo $y; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-dark w-100">Generate</button>
                </div>

            </form>

        </div>
    </div>

    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card shadow text-center summary-card">
                <div class="card-body">
                    <h5>Monthly Income</h5>
                    <h3 class="text-success">Rs. <?php echo $total_income; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center summary-card">
                <div class="card-body">
                    <h5>Monthly Expense</h5>
                    <h3 class="text-danger">Rs. <?php echo $total_expense; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center summary-card">
                <div class="card-body">
                    <h5>Monthly Balance</h5>
                    <h3 class="text-primary">Rs. <?php echo $balance; ?></h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow mt-4">
        <div class="card-body">

            <h5>Transactions for Selected Month</h5>

            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Note</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(mysqli_num_rows($transactions) > 0) { ?>
                        <?php while($row = mysqli_fetch_assoc($transactions)) { ?>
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
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No transactions found for this month.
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