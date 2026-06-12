<?php
include 'db.php';

if(isset($_POST['save'])){
    $name=$_POST['name'];
    $email=$_POST['email'];

    mysqli_query($conn,
    "INSERT INTO students(name,email)
    VALUES('$name','$email')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Form</title>
</head>
<body>

<h2>Student Registration</h2>

<form method="post">
Name:
<input type="text" name="name"><br><br>

Email:
<input type="email" name="email"><br><br>

<button name="save">Save</button>
</form>

<hr>

<?php
$result=mysqli_query($conn,"SELECT * FROM students");

while($row=mysqli_fetch_assoc($result)){
    echo $row['id']." - ";
    echo $row['name']." - ";
    echo $row['email']."<br>";
}
?>

</body>
</html>