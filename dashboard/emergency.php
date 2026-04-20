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
    <title>Emergency Aid – MediMind Pro</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .emg-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .emg-card {
            padding: 2rem;
            border-radius: 16px;
            color: white;
            text-align: center;
            box-shadow: var(--shadow-lg);
            transition: 0.3s;
        }

        .emg-card:hover {
            transform: translateY(-5px);
        }

        .emg-ambulance {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .emg-police {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
        }

        .emg-fire {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .emg-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: rgba(255, 255, 255, 0.2);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .emg-number {
            font-size: 2.5rem;
            font-weight: 900;
            margin: 1rem 0;
            display: block;
        }

        .guide-section {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            margin-top: 2rem;
            box-shadow: var(--shadow);
        }

        .guide-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--gray-100);
        }

        .guide-item:last-child {
            border-bottom: none;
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
            <h1 class="page-title" style="color: var(--danger);">Emergency Aid</h1>
            <p class="page-subtitle">Quick access to emergency contacts and first-aid guides.</p>

            <div class="emg-grid">
                <div class="emg-card emg-ambulance">
                    <div class="emg-icon"><i class="fas fa-ambulance"></i></div>
                    <h3>Medical Emergency</h3>
                    <span class="emg-number">108</span>
                    <p>Call immediately for ambulance services.</p>
                    <a href="tel:108" class="btn" style="background:white; color:var(--danger); margin-top:1rem;">Call Now</a>
                </div>

                <div class="emg-card emg-police">
                    <div class="emg-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Police Support</h3>
                    <span class="emg-number">100</span>
                    <p>For accidents or safety threats.</p>
                    <a href="tel:100" class="btn" style="background:white; color:#2563eb; margin-top:1rem;">Call Now</a>
                </div>

                <div class="emg-card emg-fire">
                    <div class="emg-icon"><i class="fas fa-fire-extinguisher"></i></div>
                    <h3>Fire & Rescue</h3>
                    <span class="emg-number">101</span>
                    <p>For fire emergencies.</p>
                    <a href="tel:101" class="btn" style="background:white; color:#d97706; margin-top:1rem;">Call Now</a>
                </div>
            </div>

            <div class="guide-section">
                <h2 style="margin-bottom:1.5rem;">Quick First Aid Guides</h2>

                <div class="guide-item">
                    <i class="fas fa-heartbeat" style="font-size:2rem; color:var(--danger);"></i>
                    <div>
                        <h3 style="font-size:1.1rem; margin-bottom:0.25rem;">CPR (Cardiopulmonary Resuscitation)</h3>
                        <p style="color:var(--gray-600);">Push hard and fast in the center of the chest. 100-120 compressions per minute.</p>
                    </div>
                </div>

                <div class="guide-item">
                    <i class="fas fa-burn" style="font-size:2rem; color:var(--warning);"></i>
                    <div>
                        <h3 style="font-size:1.1rem; margin-bottom:0.25rem;">Burns</h3>
                        <p style="color:var(--gray-600);">Cool the burn under cool running water for at least 20 minutes. Do not use ice.</p>
                    </div>
                </div>

                <div class="guide-item">
                    <i class="fas fa-cut" style="font-size:2rem; color:var(--secondary);"></i>
                    <div>
                        <h3 style="font-size:1.1rem; margin-bottom:0.25rem;">Bleeding</h3>
                        <p style="color:var(--gray-600);">Apply direct pressure to the wound with a clean cloth until bleeding stops.</p>
                    </div>
                </div>
            </div>

        </main>

    </div>

</body>

</html>