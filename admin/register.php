<?php
include "common/db_connection.php";

$message = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $number = trim($_POST['number']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert User
    $sql = "INSERT INTO users (name, email, number, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $number, $password);

    try {
        $stmt->execute();
        $message = "<div class='alert alert-success text-center'>Registration successful! <a href='index.php'>Login here</a></div>";
    } catch (mysqli_sql_exception $error) {
        if ($error->getCode() !== 1062) throw $error;
        $message = "<div class='alert alert-danger text-center'>Error: Email already exists!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Success - Create Account</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #4b79a1, #283e51);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .register-card {
        backdrop-filter: blur(30px);
        background: rgba(255, 255, 255, 0.18);
        padding: 35px;
        width: 420px;
        border-radius: 20px;
        box-shadow: 0px 10px 30px rgba(0,0,0,0.25);
        color: #fff;
    }

    .register-card h3 {
        font-weight: 600;
        text-shadow: 0px 2px 5px rgba(0,0,0,0.4);
    }

    .logo-container {
        text-align: center;
        margin-bottom: 25px;
    }

    .logo-container img {
        width: 120px;
        height: 120px;
        object-fit: contain;
    }

    input.form-control {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: #fff;
        height: 45px;
    }

    input.form-control::placeholder {
        color: #eee;
    }

    .btn-custom {
        background: #00d4ff;
        color: #000;
        font-weight: 600;
        height: 45px;
        border-radius: 10px;
    }
</style>
</head>

<body>

<div class="register-card">

    <div class="logo-container">
        <img src="assets/images/logo.png" alt="Success Logo">
    </div>

    <h3 class="text-center mb-3">Create Your Account</h3>

    <?= $message ?>

    <form method="POST"><?= csrfInput() ?>

        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>

        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>

        <div class="mb-3">
            <input type="text" name="number" class="form-control" placeholder="Phone Number" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Create Password" required>
        </div>

        <button type="submit" class="btn btn-custom w-100 mt-2">Register</button>

        <p class="text-center mt-3">Already have an account?  
            <a href="index.php" style="color:#00d4ff;">Login</a>
        </p>

    </form>
</div>

</body>
</html>
