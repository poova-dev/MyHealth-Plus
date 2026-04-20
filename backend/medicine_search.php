<?php
header("Content-Type: application/json");
require_once "../config/db.php";

if (!isset($_GET["q"])) {
    echo json_encode(["error" => "Missing query"]);
    exit;
}

$q = "%" . $_GET["q"] . "%";

$stmt = $pdo->prepare("SELECT * FROM medicines WHERE name LIKE ? OR brand LIKE ?");
$stmt->execute([$q, $q]);

echo json_encode($stmt->fetchAll());
