<?php
  $conn=new mysqli('localhost','root','','project');
  if($conn->connect_error)
  {
    die("connection failed".$conn->connect_error);
  }
  if($_SERVER["REQUEST_METHOD"] == "POST")
  {
    $fname=$_POST["fname"];
    $email=$_POST["email"];
    $uname=$_POST["username"];
    $pass=$_POST["password"];
    $confirmpass=$_POST["cpassword"];
    if (empty($fname) || empty($email) || empty($pass) || empty($confirmpass)||empty($uname)) {
    die("All fields are required!");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format!");
    }
    if (strlen($pass) < 6) {
    die("Password must be at least 6 characters long.");
    }
    if ($pass !== $confirmpass) {
    die("Passwords do not match!");
    }
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
    $sql="SELECT * FROM students WHERE email='$email'";
    $result=$conn->query($sql);
    if($result->num_rows>0)
    {
        die("This email is already registered. Please use another email.");
    }
    $sql="INSERT into students(firstname,email,username,password)
          values('$fname','$email','$uname','$hashed_password')";
    if ($conn->query($sql) === TRUE) {
        header("Location: example.html");
		exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>