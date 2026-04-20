<?php
header("Content-Type: application/json; charset=utf-8");

session_start();
require_once "../config/db.php";
$config = require "../config/genai.php";

if (empty($config["gemini_api_key"])) {
    echo json_encode(["error" => "API Key missing. Please configure config/genai.php."]);
    exit;
}

require_once "rate_limiter.php";

if (!rate_limit("symptom_ai", 10, 60)) {
    http_response_code(429);
    echo json_encode(["error" => "Too many requests"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$symptoms = trim($data["symptoms"] ?? "");

if (!$symptoms) {
    echo json_encode(["error" => "Symptoms required"]);
    exit;
}

$prompt = "Act as a medical assistant (not a doctor). Analyze the symptoms: "
    . $symptoms
    . ". Return JSON with keys: possible_causes, urgency, recommendations.";

$payload = [
    "model" => $config["model"],
    "contents" => [
        ["parts" => [["text" => $prompt]]]
    ]
];

$apiUrl = $config["api_base"] . $config["model"] . ":generate";

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "x-goog-api-key: " . $config["gemini_api_key"]
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
curl_close($ch);

echo $response;
