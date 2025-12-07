<?php
header('Content-Type: application/json');

require_once 'config.php';

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    $data = $_POST;
}

// Проверка обязательных полей
if (
    !isset($data['art_id']) ||
    !isset($data['edit-title']) ||
    !isset($data['edit-content']) ||
    !isset($data['edit-language'])
) {
    echo json_encode(["error" => "Missing required fields"]);
    exit;
}

$article_id = intval($data['art_id']); 
$title = $conn->real_escape_string($data['edit-title']);
$content = $conn->real_escape_string($data['edit-content']);
$language = $conn->real_escape_string($data['edit-language']);

$result = $conn->query("SELECT id FROM articles WHERE id = $article_id");
if ($result->num_rows === 0) {
    echo json_encode(["error" => "Article not found"]);
    exit;
}

$sql = "
    UPDATE articles
    SET art_name = '$title',
        art_content = '$content',
        art_lang = '$language'
    WHERE id = $article_id
";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "id" => $article_id]);
} else {
    echo json_encode(["error" => $conn->error]);
}

$conn->close();
