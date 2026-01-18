<?php

$server="localhost";
$user="root";
$pass="";
$db="students_info";

$con=mysqli_connect($server,$user,$pass,"");
if ($con) {
	echo "connection success <br>";
	$s="CREATE DATABASE $db";
	$r=$con->query($s);
	if ($r) {
		echo "database created <br>";
		# code...
	}
	else
	{
		echo "something is wrong";
	}
}

$conn=mysqli_connect($server,$user,$pass,$db);
if($conn)
{
	$s1="CREATE TABLE student(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL,email VARCHAR(50), course VARCHAR(50))";
	$r1=$conn->query($s1);
	

	if($r1)
	{
		echo "table created <br>";
	}
	else 
	{
		echo "table not cteated <br>";
	}
}



$conn1 = mysqli_connect($server, $user, $pass, $db);

if (!$conn1) {
    echo "Connection failed: ";
}
$s2="INSERT INTO student(id,name,email,course)VALUES(1,'shushant','sha@gmail.com','BCA')";

$r2=$conn1->query($s2);
$sql = "SELECT id, name, email, course FROM student";
$result = mysqli_query($conn1, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
          </tr>";

    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["email"] . "</td>";
        echo "<td>" . $row["course"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}

mysqli_close($conn1);







?>