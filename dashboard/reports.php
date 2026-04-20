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
    <title>Medical Reports – MediMind Pro</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .upload-area {
            border: 2px dashed var(--gray-300);
            border-radius: 16px;
            padding: 3rem;
            text-align: center;
            background: var(--gray-50);
            cursor: pointer;
            transition: 0.3s;
        }

        .upload-area:hover {
            border-color: var(--primary);
            background: #eef2ff;
        }

        .upload-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .reports-list {
            display: grid;
            gap: 1rem;
            margin-top: 2rem;
        }

        .report-item {
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid var(--gray-100);
        }

        .report-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .file-icon {
            font-size: 1.5rem;
            color: var(--secondary);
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
            <h1 class="page-title">Medical Reports</h1>
            <p class="page-subtitle">Upload and analyze your medical documents using AI.</p>

            <div class="upload-area" onclick="document.getElementById('fileInput').click()">
                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                <h3 style="margin-bottom:0.5rem;">Click to Upload Report</h3>
                <p style="color:var(--gray-500);">Supported formats: PDF, JPG, PNG (Max 5MB)</p>
                <input type="file" id="fileInput" style="display:none" accept=".pdf,.jpg,.png">
            </div>

            <h2 style="margin-top:2.5rem; font-size:1.25rem;">Recent Uploads</h2>

            <div class="reports-list">
                <!-- Mock Data -->
                <div class="report-item">
                    <div class="report-info">
                        <i class="fas fa-file-pdf file-icon" style="color:#ef4444;"></i>
                        <div>
                            <div style="font-weight:600;">Blood Test Results.pdf</div>
                            <div style="font-size:0.85rem; color:var(--gray-500);">Uploaded on Jan 20, 2026</div>
                        </div>
                    </div>
                    <button class="btn" style="width:auto; padding:0.5rem 1rem; font-size:0.9rem; background:var(--gray-100); color:var(--gray-700);">
                        <i class="fas fa-eye"></i> View
                    </button>
                </div>

                <div class="report-item">
                    <div class="report-info">
                        <i class="fas fa-file-image file-icon" style="color:#3b82f6;"></i>
                        <div>
                            <div style="font-weight:600;">X-Ray Scan.jpg</div>
                            <div style="font-size:0.85rem; color:var(--gray-500);">Uploaded on Jan 15, 2026</div>
                        </div>
                    </div>
                    <button class="btn" style="width:auto; padding:0.5rem 1rem; font-size:0.9rem; background:var(--gray-100); color:var(--gray-700);">
                        <i class="fas fa-eye"></i> View
                    </button>
                </div>
            </div>

        </main>

    </div>

    <script>
        document.getElementById('fileInput').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                alert("Upload feature coming soon! This is a demo interface.");
            }
        });
    </script>

</body>

</html>