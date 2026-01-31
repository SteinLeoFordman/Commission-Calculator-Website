<!DOCTYPE html>
<html>
<head>
    <title>Sales Commission Form</title>
</head>
<body>

<h2>Enter Sales Amount</h2>

<form method="POST" action="ls4_4commission.php">
    <label for="sales">Sales Amount (RM):</label>
    <input type="number" name="sales" step="0.01" required><br><br>

    <input type="submit" value="Calculate Commission">
</form>

</body>
</html>
