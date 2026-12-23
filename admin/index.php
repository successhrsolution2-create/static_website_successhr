<?php
include "common/db_connection.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $bootstrapEmail = getenv('ADMIN_EMAIL');
    $bootstrapPassword = getenv('ADMIN_PASSWORD');
    if ($bootstrapEmail && $bootstrapPassword && strcasecmp($bootstrapEmail, $email) === 0 && hash_equals($bootstrapPassword, $password)) {
        $conn->execute_query('INSERT IGNORE INTO users (name,email,number,password) SELECT ?,?,?,? WHERE NOT EXISTS (SELECT 1 FROM users)', ['Administrator', $email, '', password_hash($password, PASSWORD_DEFAULT)]);
    }
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        signIn($conn, $user['id']);
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Success HR | Admin login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
    body {
        background: linear-gradient(135deg, #4b79a1, #283e51);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: Arial, sans-serif;
    }
    .login-box {
        background: #fff;
        padding: 35px;
        width: 400px;
        border-radius: 15px;
        box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
    }
    .icon-box {
        width: 90px;
        height: 90px;
        background: #e3e6ea;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 15px;
        font-size: 50px;
        color: #495057;
    }
</style>
</head>

<body>

<div class="login-box">
    <div class="icon-box"><i class="bi bi-person-circle"></i></div>
    <h3 class="text-center mb-4">Welcome Back</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required placeholder="Enter email">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Enter password">
        </div>

        <button class="btn btn-primary w-100">Login</button>

        
    </form>
</div>

</body>
</html>
