<html>
<head>
	<title>SPORTS</title>
</head>
<body>
<h2>List of INDIAN Cricket Players </h2>
<?php
$players=array("Virat Kohli","Rohit Sharma","Jasprit Bumrah","Shubman Gill","Yashasvi Jaiswal","Rishabh Pant","Hardik Pandya","Ravindra Jadeja");
echo"<table border='1'>";

echo"<tr>";
echo"<th>SL.No</th>";
echo"<th>players Name</th>";
echo"</tr>";

for($i=0;$i <count($players);$i++)
{
	echo"<tr>";
	echo"<td>".($i+1)."</td>";
	echo"<td>".$players[$i]."</td>";
	echo"</tr>";
}
echo"</table>";
?>
</body>
</html>