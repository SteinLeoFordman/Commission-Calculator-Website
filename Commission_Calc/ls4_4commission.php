<!DOCTYPE html>
<html>
<head>
    <title>Commission Result</title>
</head>
<body>

<h2>Commission Calculation Result</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sales = $_POST['sales'];
    $baseSalary = 1250;
    $commissionRate = 0;

    // Determine commission rate based on sales amount
    if ($sales <= 2000) {
        $commissionRate = 0.03;
    } elseif ($sales > 2000 && $sales < 5000) {
        $commissionRate = 0.05;
    } elseif ($sales >= 5000) {
        $commissionRate = 0.07;
    }

    $commission = $sales * $commissionRate;
    $totalSalary = $baseSalary + $commission;

    echo "Sales Amount: RM " . number_format($sales, 2) . "<br>";
    echo "Commission Rate: " . ($commissionRate * 100) . "%<br>";
    echo "Commission Earned: RM " . number_format($commission, 2) . "<br>";
    echo "Total Salary: RM " . number_format($totalSalary, 2);
} else {
    echo "No sales data received.";
}
?>

</body>
</html>
