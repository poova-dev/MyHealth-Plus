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
    <title>Medicine Database – MediMind Pro</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .search-container {
            margin-bottom: 2rem;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 1.25rem 1.5rem;
            padding-left: 3.5rem;
            font-size: 1.1rem;
            border: 2px solid var(--gray-200);
            border-radius: 16px;
            transition: all 0.3s;
            background: white;
            box-shadow: var(--shadow-sm);
        }

        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        .search-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 1.2rem;
        }

        .medicine-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .medicine-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: 0.3s;
            border: 1px solid var(--gray-100);
        }

        .medicine-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .med-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
        }

        .med-brand {
            font-size: 0.9rem;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .med-desc {
            font-size: 0.95rem;
            color: var(--gray-600);
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .med-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid var(--gray-100);
            font-size: 0.9rem;
        }

        .med-price {
            font-weight: 700;
            color: var(--gray-900);
            font-size: 1.1rem;
        }

        .stock-tag {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stock-in {
            background: #dcfce7;
            color: #16a34a;
        }

        .stock-low {
            background: #fef3c7;
            color: #d97706;
        }

        .stock-out {
            background: #fee2e2;
            color: #dc2626;
        }

        .no-results {
            text-align: center;
            padding: 3rem;
            color: var(--gray-500);
            grid-column: 1 / -1;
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
            <h1 class="page-title">Medicine Database</h1>
            <p class="page-subtitle">Search for medications, pricing, and availability details.</p>

            <div style="margin-top: 2rem;">
                <div class="search-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search by medicine name or brand..." onkeyup="searchMedicine()">
                </div>

                <div id="medicineGrid" class="medicine-grid">
                    <!-- Data will be populated here -->
                    <div class="no-results">
                        <i class="fas fa-search" style="font-size:3rem; opacity:0.2; margin-bottom:1rem;"></i>
                        <p>Start typing to search for medicines...</p>
                    </div>
                </div>
            </div>
        </main>

    </div>

    <script>
        let typingTimer;
        const doneTypingInterval = 300; // ms

        function searchMedicine() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(fetchMedicines, doneTypingInterval);
        }

        async function fetchMedicines() {
            const query = document.getElementById('searchInput').value.trim();
            const grid = document.getElementById('medicineGrid');

            if (query.length === 0) {
                grid.innerHTML = `
            <div class="no-results">
                <i class="fas fa-search" style="font-size:3rem; opacity:0.2; margin-bottom:1rem;"></i>
                <p>Start typing to search for medicines...</p>
            </div>
        `;
                return;
            }

            try {
                grid.innerHTML = '<div class="no-results"><i class="fas fa-spinner fa-spin"></i> Searching...</div>';

                const response = await fetch(`../backend/medicine_search.php?q=${encodeURIComponent(query)}`);
                const medicines = await response.json();

                grid.innerHTML = '';

                if (medicines.length === 0) {
                    grid.innerHTML = `
                <div class="no-results">
                    <i class="fas fa-prescription-bottle" style="font-size:3rem; opacity:0.2; margin-bottom:1rem;"></i>
                    <p>No medicines found matching "${query}"</p>
                </div>
            `;
                    return;
                }

                medicines.forEach(med => {
                    const stockClass = med.stock > 10 ? 'stock-in' : (med.stock > 0 ? 'stock-low' : 'stock-out');
                    const stockText = med.stock > 10 ? 'In Stock' : (med.stock > 0 ? 'Low Stock' : 'Out of Stock');

                    const card = document.createElement('div');
                    card.className = 'medicine-card';
                    card.innerHTML = `
                <div class="med-name">${med.name}</div>
                <div class="med-brand">${med.brand || 'Generic'}</div>
                <div class="med-desc">${med.description || 'No description available.'}</div>
                <div class="med-meta">
                    <div class="med-price">$${parseFloat(med.price).toFixed(2)}</div>
                    <div class="stock-tag ${stockClass}">${stockText}</div>
                </div>
            `;
                    grid.appendChild(card);
                });

            } catch (error) {
                console.error('Error:', error);
                grid.innerHTML = '<div class="no-results" style="color:var(--danger)">Error fetching data</div>';
            }
        }
    </script>

</body>

</html>