<?php
include('config.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$income_query = mysqli_query($conn, "SELECT SUM(amount) AS total_income FROM transactions WHERE user_id='$user_id' AND type='income'");
$income_data = mysqli_fetch_assoc($income_query);
$total_income = $income_data['total_income'] ?? 0;

$expense_query = mysqli_query($conn, "SELECT SUM(amount) AS total_expense FROM transactions WHERE user_id='$user_id' AND type='expense'");
$expense_data = mysqli_fetch_assoc($expense_query);
$total_expense = $expense_data['total_expense'] ?? 0;

$balance = $total_income - $total_expense;

$latest_query = mysqli_query($conn, "
    SELECT transactions.*, categories.name AS category_name
    FROM transactions
    JOIN categories ON transactions.category_id = categories.id
    WHERE transactions.user_id='$user_id'
    ORDER BY transactions.transaction_date DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Expense Tracker</span>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <h3>Welcome, <?php echo $_SESSION['user_name']; ?></h3>

    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card shadow text-center summary-card">
                <div class="card-body">
                    <h5>Total Income</h5>
                    <h3 class="text-success">Rs. <?php echo $total_income; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center summary-card">
                <div class="card-body">
                    <h5>Total Expense</h5>
                    <h3 class="text-danger">Rs. <?php echo $total_expense; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center summary-card">
                <div class="card-body">
                    <h5>Balance</h5>
                    <h3 class="text-primary">Rs. <?php echo $balance; ?></h3>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-4">
        <a href="add_transaction.php" class="btn btn-primary">Add Transaction</a>
        <a href="transactions.php" class="btn btn-secondary">View Transactions</a>
        <a href="categories.php" class="btn btn-dark">Categories</a>
        <a href="report.php" class="btn btn-success">Reports</a>
    </div>

    <div class="card shadow mt-4">
        <div class="card-body">
            <h4>Income vs Expense Chart</h4>
            <canvas id="expenseChart" height="100"></canvas>
        </div>
    </div>

    <div class="card shadow mt-4">
        <div class="card-body">
            <h4>Latest Transactions</h4>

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
                    <?php if(mysqli_num_rows($latest_query) > 0) { ?>
                        <?php while($row = mysqli_fetch_assoc($latest_query)) { ?>
                        <tr>
                            <td><?php echo $row['transaction_date']; ?></td>
                            <td><?php echo ucfirst($row['type']); ?></td>
                            <td><?php echo $row['category_name']; ?></td>
                            <td>Rs. <?php echo $row['amount']; ?></td>
                            <td><?php echo $row['note']; ?></td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">No transactions found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

<script>
const ctx = document.getElementById('expenseChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Income', 'Expense', 'Balance'],
        datasets: [{
            label: 'Amount in Rs.',
            data: [
                <?php echo $total_income; ?>,
                <?php echo $total_expense; ?>,
                <?php echo $balance; ?>
            ],
            backgroundColor: [
                'rgba(25, 135, 84, 0.7)',
                'rgba(220, 53, 69, 0.7)',
                'rgba(13, 110, 253, 0.7)'
            ],
            borderColor: [
                'rgba(25, 135, 84, 1)',
                'rgba(220, 53, 69, 1)',
                'rgba(13, 110, 253, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>