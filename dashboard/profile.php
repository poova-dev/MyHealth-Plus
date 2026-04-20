<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}
require_once "../config/db.php";

// Fetch user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile – MediMind Pro</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .profile-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow);
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 800;
            margin: 0 auto 1.5rem;
        }

        .profile-info {
            text-align: left;
            margin-top: 2rem;
        }

        .info-group {
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--gray-100);
            padding-bottom: 1rem;
        }

        .info-label {
            font-size: 0.85rem;
            color: var(--gray-500);
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .info-value {
            font-size: 1.1rem;
            color: var(--gray-900);
            font-weight: 500;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header>
        <div class="logo">
            <i class="fas fa-brain" style="color: var(--primary);"></i>
            <span style="font-weight:800; color: var(--gray-900); margin-left:8px;">MediMind Pro</span>
        </div>
        <div class="user-profile">
            <span>Welcome, <b><?= htmlspecialchars($_SESSION["name"]); ?></b></span>
        </div>
    </header>

    <div class="main-container">

        <!-- Sidebar -->
        <?php include "../assets/components/sidebar.html"; ?>

        <main class="content">
            <h1 class="page-title">My Profile</h1>
            <p class="page-subtitle">Manage your account information.</p>

            <div class="profile-card" style="margin-top: 2rem;">
                <div class="profile-avatar">
                    <?= strtoupper(substr($user["name"], 0, 1)); ?>
                </div>

                <h2 style="font-size:1.5rem; margin-bottom:0.5rem;"><?= htmlspecialchars($user["name"]); ?></h2>
                <p style="color:var(--gray-500);"><?= htmlspecialchars($user["email"]); ?></p>

                <div class="profile-info">
                    <div class="info-group">
                        <div class="info-label">Full Name</div>
                        <div class="info-value"><?= htmlspecialchars($user["name"]); ?></div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Email Address</div>
                        <div class="info-value"><?= htmlspecialchars($user["email"]); ?></div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Member Since</div>
                        <div class="info-value"><?= date("F j, Y", strtotime($user["created_at"])); ?></div>
                    </div>
                </div>

                <button class="btn btn-primary" style="margin-top:1rem;">
                    <i class="fas fa-edit"></i> Edit Profile
                </button>
            </div>

        </main>

    </div>

</body>

</html>