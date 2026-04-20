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
    <title>Find Facilities – MediMind Pro</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .map-container {
            height: 400px;
            background: #e5e7eb;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-500);
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .facility-list {
            display: grid;
            gap: 1.5rem;
        }

        .facility-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.3s;
        }

        .facility-card:hover {
            transform: translateX(5px);
            border-left: 5px solid var(--primary);
        }

        .fac-info h3 {
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
        }

        .fac-info p {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .fac-rating {
            background: var(--gray-100);
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .filter-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: white;
            border: 1px solid var(--gray-300);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            color: var(--gray-600);
            transition: 0.3s;
        }

        .filter-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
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
            <h1 class="page-title">Find Nearby Facilities</h1>
            <p class="page-subtitle">Locate hospitals, clinics, and pharmacies near you.</p>

            <div class="filter-bar" style="margin-top:2rem;">
                <button class="filter-btn active" onclick="setFilter('hospital')">Hospitals</button>
                <button class="filter-btn" onclick="setFilter('pharmacy')">Pharmacies</button>
                <button class="filter-btn" onclick="setFilter('doctor')">Clinics</button>
            </div>

            <div class="map-container" id="mapView">
                <div style="text-align:center;">
                    <i class="fas fa-map-marked-alt" style="font-size:3rem; opacity:0.3; margin-bottom:1rem;"></i>
                    <p>Click "Locate Me" to load facilities.</p>
                    <button class="btn btn-primary" onclick="getLocation()" style="margin-top:1rem; width:auto; display:inline-flex;">
                        <i class="fas fa-location-arrow"></i> Locate Me
                    </button>
                </div>
            </div>

            <div id="facilityList" class="facility-list">
                <!-- Results go here -->
            </div>

        </main>

    </div>

    <script>
        let currentFilter = 'hospital';

        function setFilter(type) {
            currentFilter = type;
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            // Rerun search if location is known
            if (window.lastLat && window.lastLng) {
                fetchFacilities(window.lastLat, window.lastLng);
            }
        }

        function getLocation() {
            const mapDiv = document.getElementById('mapView');
            mapDiv.innerHTML = '<p><i class="fas fa-spinner fa-spin"></i> Getting your location...</p>';

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition, showError);
            } else {
                mapDiv.innerHTML = "Geolocation is not supported by this browser.";
            }
        }

        function showPosition(position) {
            window.lastLat = position.coords.latitude;
            window.lastLng = position.coords.longitude;
            fetchFacilities(position.coords.latitude, position.coords.longitude);
        }

        function showError(error) {
            const mapDiv = document.getElementById('mapView');
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    mapDiv.innerHTML = "User denied the request for Geolocation.";
                    break;
                case error.POSITION_UNAVAILABLE:
                    mapDiv.innerHTML = "Location information is unavailable.";
                    break;
                case error.TIMEOUT:
                    mapDiv.innerHTML = "The request to get user location timed out.";
                    break;
                case error.UNKNOWN_ERROR:
                    mapDiv.innerHTML = "An unknown error occurred.";
                    break;
            }
        }

        async function fetchFacilities(lat, lng) {
            const listDiv = document.getElementById('facilityList');
            const mapDiv = document.getElementById('mapView');

            mapDiv.innerHTML = `<iframe width="100%" height="100%" frameborder="0" style="border:0" 
        src="https://maps.google.com/maps?q=${lat},${lng}&z=14&output=embed"></iframe>`;

            listDiv.innerHTML = '<p style="text-align:center; color:var(--gray-500);">Searching nearby facilities...</p>';

            try {
                const response = await fetch(`../backend/location_search.php?lat=${lat}&lng=${lng}&type=${currentFilter}`);
                const data = await response.json();

                listDiv.innerHTML = '';

                if (data.results && data.results.length > 0) {
                    data.results.forEach(place => {
                        const isOpen = place.opening_hours && place.opening_hours.open_now ?
                            '<span style="color:var(--success); font-size:0.8rem; font-weight:700;">OPEN NOW</span>' :
                            '<span style="color:var(--gray-400); font-size:0.8rem;">DETAILS UNAVAILABLE</span>';

                        const div = document.createElement('div');
                        div.className = 'facility-card';
                        div.innerHTML = `
                    <div class="fac-info">
                        <h3>${place.name}</h3>
                        <p><i class="fas fa-map-marker-alt" style="color:var(--primary);"></i> ${place.vicinity}</p>
                        <div style="margin-top:0.5rem;">${isOpen}</div>
                    </div>
                    <div class="fac-rating">
                        <i class="fas fa-star" style="color:var(--accent);"></i> ${place.rating || 'N/A'}
                    </div>
                `;
                        listDiv.appendChild(div);
                    });
                } else {
                    // Fallback mock data if API fails or returns no results (likely due to missing key)
                    listDiv.innerHTML = `
                <div style="background:var(--warning); color:white; padding:1rem; border-radius:12px; margin-bottom:1rem; text-align:center;">
                    Note: Google Places API key might be missing or invalid. Showing demo data.
                </div>
            `;

                    const mockData = [{
                            name: "City General Hospital",
                            address: "123 Main St, Cityville",
                            rating: 4.5,
                            open: true
                        },
                        {
                            name: "Sunrise Clinic",
                            address: "456 Oak Ave, Townsburg",
                            rating: 4.2,
                            open: true
                        },
                        {
                            name: "HealthPlus Pharmacy",
                            address: "789 Pine Ln, Villageton",
                            rating: 4.8,
                            open: false
                        }
                    ];

                    mockData.forEach(place => {
                        const div = document.createElement('div');
                        div.className = 'facility-card';
                        div.innerHTML = `
                    <div class="fac-info">
                        <h3>${place.name}</h3>
                        <p><i class="fas fa-map-marker-alt" style="color:var(--primary);"></i> ${place.address}</p>
                        <div style="margin-top:0.5rem;">
                             ${place.open ? '<span style="color:var(--success); font-size:0.8rem; font-weight:700;">OPEN NOW</span>' : '<span style="color:var(--danger); font-size:0.8rem; font-weight:700;">CLOSED</span>'}
                        </div>
                    </div>
                    <div class="fac-rating">
                        <i class="fas fa-star" style="color:var(--accent);"></i> ${place.rating}
                    </div>
                `;
                        listDiv.appendChild(div);
                    });
                }

            } catch (err) {
                console.error(err);
                listDiv.innerHTML = '<p style="text-align:center; color:var(--danger);">Failed to load facilities.</p>';
            }
        }
    </script>

</body>

</html>