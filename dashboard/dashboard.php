<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediMind Pro | Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        <!-- Main Content -->
        <main class="content">
            <h1 class="page-title">Health Dashboard</h1>
            <p class="page-subtitle">Overview of your health metrics and recent activity.</p>

            <!-- Stats Grid -->
            <div class="stats-grid" style="margin-top: 2rem;">

                <div class="stat-card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <h3 style="color:var(--gray-500); font-size:0.875rem;">Health Status</h3>
                            <p style="font-size:1.5rem; font-weight:800; color:var(--success);">Good</p>
                        </div>
                        <i class="fas fa-heartbeat" style="font-size:2rem; color:var(--success); opacity:0.2;"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <h3 style="color:var(--gray-500); font-size:0.875rem;">Upcoming Consultations</h3>
                            <p style="font-size:1.5rem; font-weight:800; color:var(--primary);">0</p>
                        </div>
                        <i class="fas fa-user-md" style="font-size:2rem; color:var(--primary); opacity:0.2;"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <h3 style="color:var(--gray-500); font-size:0.875rem;">Active Prescriptions</h3>
                            <p style="font-size:1.5rem; font-weight:800; color:var(--warning);">2</p>
                        </div>
                        <i class="fas fa-pills" style="font-size:2rem; color:var(--warning); opacity:0.2;"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <h3 style="color:var(--gray-500); font-size:0.875rem;">Recent Reports</h3>
                            <p style="font-size:1.5rem; font-weight:800; color:var(--info);">5</p>
                        </div>
                        <i class="fas fa-file-medical-alt" style="font-size:2rem; color:var(--info); opacity:0.2;"></i>
                    </div>
                </div>

            </div>

            <!-- Quick Actions -->
            <h2 style="margin-top:3rem; font-size:1.25rem; margin-bottom:1rem;">Quick Actions</h2>
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1rem;">
                <a href="symptoms.php" class="btn btn-primary" style="text-decoration:none;">
                    <i class="fas fa-stethoscope"></i> Analyze Symptoms
                </a>
                <a href="chat.php" class="btn" style="background:white; border:1px solid var(--gray-200); text-decoration:none; color:var(--gray-700);">
                    <i class="fas fa-comments"></i> Ask AI Assistant
                </a>
                <a href="medicine.php" class="btn" style="background:white; border:1px solid var(--gray-200); text-decoration:none; color:var(--gray-700);">
                    <i class="fas fa-search"></i> Search Medicine
                </a>
            </div>

        </main>
    </div>

</body>

</html>