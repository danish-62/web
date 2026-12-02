
<!DOCTYPE html>
<html>
<head>
    <title>Income Tax Calculator</title>
</head>
<body>

<h2>Income Tax Calculator</h2>

<form method="post">

    Name:
    <input type="text" name="name" required>

    <br><br>

    PAN Number:
    <input type="text" name="pan"
           maxlength="10"
	   minlength="10"

           pattern="[A-Za-z]{5}[0-9]{4}[A-Za-z]"
           required>

    <br><br>

    Annual Income:
    <input type="number" name="income" min="0" required>

    <br><br>

    <input type="submit" value="Calculate">

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $name = htmlspecialchars($_POST['name']);
    $pan = htmlspecialchars(strtoupper($_POST['pan']));
    $income = (float) $_POST['income'];

    if ($income <= 250000)
    {
        $tax = 0;
    }
    elseif ($income <= 500000)
    {
        $tax = $income * 5 / 100;
    }
    elseif ($income <= 1000000)
    {
        $tax = $income * 20 / 100;
    }
    else
    {
        $tax = $income * 30 / 100;
    }

    echo "<h3>Tax Details</h3>";

    echo "Name: " . $name . "<br>";
    echo "PAN Number: " . $pan . "<br>";
    echo "Annual Income: ₹" . $income . "<br>";
    echo "Calculated Tax: ₹" . $tax;
}

?>

</body>
</html>