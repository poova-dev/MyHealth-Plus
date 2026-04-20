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
    <title>Symptom Analyzer – MediMind Pro</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .result-box {
            display: none;
            margin-top: 2rem;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow);
            border-left: 5px solid var(--primary);
        }

        .loading {
            display: none;
            text-align: center;
            margin-top: 2rem;
            color: var(--gray-500);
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
            <h1 class="page-title">AI Symptom Analyzer</h1>
            <p class="page-subtitle">Describe your symptoms in detail for an intelligent specific health assessment.</p>

            <div class="stat-card" style="margin-top: 2rem;">
                <h2><i class="fas fa-notes-medical" style="color:var(--primary); margin-right:8px;"></i> Describe Symptoms</h2>
                <textarea id="symptomsInput" style="width:100%; height:150px; padding:1rem; margin-top:1rem; border-radius:12px; border:1px solid var(--gray-300); resize: vertical;"
                    placeholder="Example: I have had a throbbing headache on one side for 2 days, sensitivity to light, and mild nausea..."></textarea>

                <button onclick="analyzeSymptoms()" class="btn btn-primary" style="margin-top:1rem; width: auto; padding-left: 2rem; padding-right: 2rem;">
                    <i class="fas fa-microscope"></i> Analyze Now
                </button>
            </div>

            <!-- Loading State -->
            <div id="loading" class="loading">
                <i class="fas fa-spinner fa-spin fa-2x"></i>
                <p style="margin-top:0.5rem;">Analyzing your symptoms with AI...</p>
            </div>

            <!-- Results Area -->
            <div id="results" class="result-box">
                <h2 style="margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;">
                    <i class="fas fa-clipboard-check" style="color:var(--success);"></i> Analysis Report
                </h2>

                <div style="margin-bottom:1.5rem;">
                    <h4 style="color:var(--gray-500); font-size:0.85rem; text-transform:uppercase; letter-spacing:0.5px;">Possible Causes</h4>
                    <p id="res-causes" style="font-size:1.1rem; font-weight:600; color:var(--gray-800); margin-top:0.25rem;"></p>
                </div>

                <div style="margin-bottom:1.5rem;">
                    <h4 style="color:var(--gray-500); font-size:0.85rem; text-transform:uppercase; letter-spacing:0.5px;">Urgency Level</h4>
                    <div id="res-urgency-badge" style="display:inline-block; padding:0.25rem 1rem; border-radius:20px; font-weight:700; font-size:0.9rem; margin-top:0.25rem;"></div>
                    <p id="res-urgency" style="margin-top:0.25rem;"></p>
                </div>

                <div>
                    <h4 style="color:var(--gray-500); font-size:0.85rem; text-transform:uppercase; letter-spacing:0.5px;">Recommendations</h4>
                    <ul id="res-recommendations" style="margin-top:0.5rem; padding-left:1.5rem; color:var(--gray-700);"></ul>
                </div>

                <div style="margin-top:2rem; padding-top:1rem; border-top:1px solid var(--gray-200); font-size:0.85rem; color:var(--gray-500); font-style:italic;">
                    <i class="fas fa-exclamation-triangle"></i> Disclaimer: This is an AI-generated analysis and not a substitute for professional medical advice. Please consult a doctor for severe symptoms.
                </div>
            </div>

        </main>

    </div>

    <script>
        async function analyzeSymptoms() {
            const input = document.getElementById('symptomsInput').value.trim();
            const resultBox = document.getElementById('results');
            const loading = document.getElementById('loading');

            if (!input) {
                alert("Please enter some symptoms first.");
                return;
            }

            // UI Reset
            resultBox.style.display = 'none';
            loading.style.display = 'block';

            try {
                const response = await fetch('../backend/ai_symptom.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        symptoms: input
                    })
                });

                const data = await response.json();

                if (data.error) {
                    alert("Error: " + data.error);
                } else {
                    // Parse the AI response if it's a string containing JSON, or use directly if it is object
                    // The backend returns whatever the AI returns. We asked for JSON in the prompt.
                    // But usually Gemini returns a structure with candidates. Let's check backend/ai_symptom.php again.
                    // Ah, backend echoes $response directly from curl_exec. That is the RAW Gemini API response.
                    // I need to parse the Gemini structure in JS to get the text text.

                    // The structure is usually data.candidates[0].content.parts[0].text
                    // And that text SHOULD be JSON because of the prompt instructions.

                    let aiText = "";
                    if (data.candidates && data.candidates[0].content && data.candidates[0].content.parts) {
                        aiText = data.candidates[0].content.parts[0].text;
                    } else {
                        throw new Error("Invalid response format from AI");
                    }

                    // Remove markdown code blocks if present ```json ... ```
                    aiText = aiText.replace(/```json/g, '').replace(/```/g, '').trim();

                    const analysis = JSON.parse(aiText);

                    // Populate UI
                    document.getElementById('res-causes').textContent = analysis.possible_causes || "N/A";

                    const urgency = analysis.urgency || "Unknown";
                    const urgencyBadge = document.getElementById('res-urgency-badge');
                    urgencyBadge.textContent = urgency;

                    // Color coding
                    if (urgency.toLowerCase().includes('high') || urgency.toLowerCase().includes('emergency')) {
                        urgencyBadge.style.background = '#fee2e2';
                        urgencyBadge.style.color = '#dc2626';
                    } else if (urgency.toLowerCase().includes('moderate')) {
                        urgencyBadge.style.background = '#fef3c7';
                        urgencyBadge.style.color = '#d97706';
                    } else {
                        urgencyBadge.style.background = '#dcfce7';
                        urgencyBadge.style.color = '#16a34a';
                    }

                    // Recommendations List
                    const recList = document.getElementById('res-recommendations');
                    recList.innerHTML = '';
                    if (Array.isArray(analysis.recommendations)) {
                        analysis.recommendations.forEach(rec => {
                            const li = document.createElement('li');
                            li.textContent = rec;
                            li.style.marginBottom = "0.5rem";
                            recList.appendChild(li);
                        });
                    } else {
                        recList.innerHTML = `<li>${analysis.recommendations}</li>`;
                    }

                    resultBox.style.display = 'block';
                }

            } catch (err) {
                console.error(err);
                alert("Failed to analyze symptoms. Please try again.");
            } finally {
                loading.style.display = 'none';
            }
        }
    </script>

</body>

</html>