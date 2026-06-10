<?php
include('config.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="monthly_report.csv"');

$output = fopen("php://output", "w");

fputcsv($output, array('Date', 'Type', 'Category', 'Amount', 'Note'));

$query = mysqli_query($conn, "
    SELECT transactions.*, categories.name AS category_name
    FROM transactions
    JOIN categories ON transactions.category_id = categories.id
    WHERE transactions.user_id='$user_id'
    AND MONTH(transactions.transaction_date)='$month'
    AND YEAR(transactions.transaction_date)='$year'
    ORDER BY transactions.transaction_date DESC
");

while($row = mysqli_fetch_assoc($query))
{
    fputcsv($output, array(
        $row['transaction_date'],
        $row['type'],
        $row['category_name'],
        $row['amount'],
        $row['note']
    ));
}

fclose($output);
exit();
?>