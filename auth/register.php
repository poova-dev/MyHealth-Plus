<?php
session_start();
require_once "../config/db.php"; // MySQL PDO connection

// If logged in → redirect to dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: ../dashboard/dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name           = trim($_POST["name"]);
    $email          = trim($_POST["email"]);
    $password       = trim($_POST["password"]);
    $confirm_pass   = trim($_POST["confirm_password"]);

    if ($name == "" || $email == "" || $password == "" || $confirm_pass == "") {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_pass) {
        $error = "Passwords do not match.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $error = "Email already exists.";
        } else {
            // Hash password
            $hash = password_hash($password, PASSWORD_BCRYPT);

            // Insert user
            $insert = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $insert->execute([$name, $email, $hash]);

            // Auto-login after registration
            $_SESSION["user_id"] = $pdo->lastInsertId();
            $_SESSION["name"]    = $name;
            $_SESSION["email"]   = $email;

            header("Location: ../dashboard/dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediMind Pro – Register</title>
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
                <h1>Create Your Account</h1>
                <p>Join the next generation of AI healthcare.</p>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-form-container">

                <div class="auth-form-header">
                    <h2>Create Account</h2>
                </div>

                <?php if ($error): ?>
                    <div class="error-box"><?= $error ?></div>
                <?php endif; ?>

                <form action="" method="POST">

                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-input" name="name" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" name="email" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-input" name="password" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-input" name="confirm_password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i>
                        Register
                    </button>
                </form>

                <div class="auth-link">
                    Already have an account?
                    <a href="login.php">Login</a>
                </div>

            </div>
        </div>

    </div>
</body>

</html>