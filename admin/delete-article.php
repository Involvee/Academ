<?php
header('Content-Type: application/json');
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    $data = $_POST;
}

if (!isset($data['art_id'])) {
    echo json_encode(["error" => "Missing article_id"]);
    exit;
}

$article_id = intval($data['art_id']);

$result = $conn->query("SELECT id FROM articles WHERE id = $article_id");
if ($result->num_rows === 0) {
    echo json_encode(["error" => "Article not found"]);
    exit;
}

$sql = "DELETE FROM articles WHERE id = $article_id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "id" => $article_id]);
} else {
    echo json_encode(["error" => $conn->error]);
}

$conn->close();
