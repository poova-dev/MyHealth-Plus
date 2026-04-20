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

if (!rate_limit("chat_ai", 20, 60)) {
    http_response_code(429);
    echo json_encode(["error" => "Slow down"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $uid = $_SESSION["user_id"] ?? null;
    $stmt = $pdo->prepare("SELECT role, content, created_at FROM ai_chat WHERE user_id=? ORDER BY id ASC");
    $stmt->execute([$uid]);
    echo json_encode($stmt->fetchAll());
    exit;
}

$payload_data = json_decode(file_get_contents("php://input"), true);
$user_msg = trim($payload_data["message"] ?? "");

if (!$user_msg) {
    echo json_encode(["error" => "Message required"]);
    exit;
}

// Insert user message
$uid = $_SESSION["user_id"] ?? null;
$stmt = $pdo->prepare("INSERT INTO ai_chat(user_id, role, content) VALUES (?, 'user', ?)");
$stmt->execute([$uid, $user_msg]);

// Fetch last 10 messages for context
$stmt = $pdo->prepare("SELECT role, content FROM ai_chat WHERE user_id=? ORDER BY id DESC LIMIT 10");
$stmt->execute([$uid]);
$history = array_reverse($stmt->fetchAll());

$historyText = "";
foreach ($history as $m) {
    $historyText .= strtoupper($m["role"]) . ": " . $m["content"] . "\n";
}

$prompt = "You are a helpful medical assistant (not a doctor). Be safe.\n\n"
    . $historyText
    . "ASSISTANT:";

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

// extract text
$res = json_decode($response, true);
$reply = $res["candidates"][0]["content"]["parts"][0]["text"] ?? "Sorry, I could not understand.";

$stmt = $pdo->prepare("INSERT INTO ai_chat(user_id, role, content) VALUES (?, 'assistant', ?)");
$stmt->execute([$uid, $reply]);

echo json_encode(["reply" => $reply]);
