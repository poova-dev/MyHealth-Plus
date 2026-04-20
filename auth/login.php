<?php
session_start();
require_once "../config/db.php";  // MySQL connection (pdo)

// If already logged in
if (isset($_SESSION["user_id"])) {
    header("Location: ../dashboard/dashboard.php");
    exit;
}

$error = "";

// When login form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if ($email == "" || $password == "") {
        $error = "All fields are required.";
    } else {
        // Check user
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {

            // Set session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"]   = $user["name"];
            $_SESSION["email"]  = $user["email"];

            header("Location: ../dashboard/dashboard.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediMind Pro – Login</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-logo">
                <i class="fas fa-brain"></i>
                <span>MediMind Pro</span>
            </div>
            <div class="auth-hero">
                <h1>AI-Powered Healthcare</h1>
                <p>Smart symptom analysis & personalized health tracking.</p>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-form-container">

                <div class="auth-form-header">
                    <h2>Welcome Back</h2>
                </div>

                <?php if ($error): ?>
                    <div class="error-box"><?= $error ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" name="email" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-input" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </button>
                </form>

                <div class="auth-link">
                    Don't have an account?
                    <a href="register.php">Create Account</a>
                </div>

            </div>
        </div>
    </div>
</body>

</html>