<?php
header("Content-Type: application/json");

$apiKey = "YOUR_GOOGLE_KEY"; // put your API key here

$lat = $_GET["lat"] ?? null;
$lng = $_GET["lng"] ?? null;
$type = $_GET["type"] ?? "hospital";

if (!$lat || !$lng) {
    echo json_encode(["error" => "Missing location"]);
    exit;
}

$url = "https://maps.googleapis.com/maps/api/place/nearbysearch/json?"
     . "location=$lat,$lng&radius=3000&type=$type&key=$apiKey";

echo file_get_contents($url);
