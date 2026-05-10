<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'project');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$firstname = $_POST['firstname'];
$email = $_POST['email'];
$new_password = $_POST['new_password'];

if (!empty($new_password)) {
    $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE students SET firstname=?, email=?, password=? WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $firstname, $email, $hashedPassword, $username);
} else {
    $sql = "UPDATE students SET firstname=?, email=? WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $firstname, $email, $username);
}

if ($stmt->execute()) {
    echo "<script>alert('Profile updated successfully.'); window.location.href='view_profile.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
