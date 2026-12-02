
<!DOCTYPE html>
<html>
<head>
    <title>Student Grade Card</title>
</head>
<body>

<h2>Student Grade Card</h2>

<form method="post">

    <tr>
    	<th>Student Name:</th>
    	<td><input type="text" name="name" required></td>
    </tr>
    <br><br>

    
    <tr>
        <th>Subject 1:</th>
        <td><input type="number" name="m1" required></td>
    </tr>
    <br><br>

    <tr>
    	<th>Subject 2:</th>
    <td><input type="number" name="m2" required></td>
    </tr>
    <br><br>

    <tr>
    	<th>Subject 3:</th>

    	<td><input type="number" name="m3" required></td>
    </tr>

    <br><br>

    <tr>
    	<th>Subject 4:</th>

    	<td><input type="number" name="m4" required></td>

    </tr>

    <br><br>

    <tr>
    	<th>Subject 5:</th>

    	<td><input type="number" name="m5" required></td>
    </tr>
    <br><br>

    <tr>
    	<td><input type="submit" name="submit" value="Calculate"></td>
    </tr>
</form>

<?php

if(isset($_POST['submit']))
{
    $name = $_POST['name'];

    $m1 = $_POST['m1'];
    $m2 = $_POST['m2'];
    $m3 = $_POST['m3'];
    $m4 = $_POST['m4'];
    $m5 = $_POST['m5'];

    $total = $m1 + $m2 + $m3 + $m4 + $m5;

    $avg = $total / 5;

    if($avg >= 90)
        $grade = "A+";
    elseif($avg >= 80)
        $grade = "A";
    elseif($avg >= 70)
        $grade = "B";
    elseif($avg >= 60)
        $grade = "C";
    elseif($avg >= 50)
        $grade = "D";
    else
        $grade = "Fail";

    echo "<h2>Student Grade Card</h2>";

    echo "Student Name: $name <br>";
    echo "Subject 1: $m1 <br>";
    echo "Subject 2: $m2 <br>";
    echo "Subject 3: $m3 <br>";
    echo "Subject 4: $m4 <br>";
    echo "Subject 5: $m5 <br>";

    echo "<br>Total Marks: $total / 500 <br>";
    echo "Average: $avg <br>";
    echo "Grade: $grade <br>";
}

?>

</body>
</html>