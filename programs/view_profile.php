<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'project');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please login first'); window.location.href='example.html';</script>";
    exit();
}

$user = $_SESSION['user'];
$username = $user['username'];

$sql = "SELECT * FROM students WHERE username = '$username'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #dfe9f3, #ffffff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 50px;
        }

        .profile-card {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            padding: 30px;
            max-width: 600px;
            margin: auto;
        }

        .profile-heading {
            font-size: 28px;
            font-weight: 600;
            color: #343a40;
            text-align: center;
            margin-bottom: 30px;
        }

        .info-label {
            font-weight: bold;
            color: #555;
        }

        .info-value {
            margin-bottom: 15px;
            font-size: 16px;
        }

        #updateForm {
            display: none;
            margin-top: 30px;
            border-top: 1px solid #ccc;
            padding-top: 20px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.25);
        }

        .btn-update {
            display: block;
            width: 100%;
            font-weight: bold;
        }

        .btn-toggle {
            display: block;
            margin: 20px auto 0;
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="profile-card">
    <div class="profile-heading">Welcome, <?php echo ucfirst($row['firstname']); ?>!</div>

    <div class="info">
        <div class="info-label">First Name:</div>
        <div class="info-value"><?php echo $row['firstname']; ?></div>

        <div class="info-label">Email:</div>
        <div class="info-value"><?php echo $row['email']; ?></div>

        <div class="info-label">Username:</div>
        <div class="info-value"><?php echo $row['username']; ?></div>
    </div>

    <button class="btn btn-outline-primary btn-toggle" onclick="toggleForm()">Update Your Details</button>

    <form id="updateForm" method="POST" action="update_profile.php">
        <input type="hidden" name="username" value="<?php echo $username; ?>">

        <div class="mb-3">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control" name="firstname" value="<?php echo $row['firstname']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" class="form-control" name="new_password" placeholder="Leave blank to keep current password">
        </div>

        <button type="submit" class="btn btn-success btn-update">Save Changes</button>
    </form>
</div>

<script>
    function toggleForm() {
        const form = document.getElementById('updateForm');
        form.style.display = form.style.display === 'block' ? 'none' : 'block';
    }
</script>

</body>
</html>
