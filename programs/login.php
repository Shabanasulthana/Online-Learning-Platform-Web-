<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'project');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['user'];
    $password = $_POST['passw'];

    $query = "SELECT * FROM students WHERE username = '$username'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: afterlogin.php");
            exit();
        } else {
            echo "Invalid credentials.";
        }
    } else {
        echo "No user found with this username.";
    }
}

$conn->close();
?>
