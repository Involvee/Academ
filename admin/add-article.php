<?php
header('Content-Type: application/json');

require_once 'config.php';

// Получаем данные (поддержка JSON и обычного POST)
$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    $data = $_POST;
}

// Проверка обязательных полей
if (
    !isset($data['title']) ||
    !isset($data['content']) ||
    !isset($data['language'])
) {
    echo json_encode(["error" => "Missing required fields"]);
    exit;
}

$title = $conn->real_escape_string($data['title']);
$content = $conn->real_escape_string($data['content']);
$language = $conn->real_escape_string($data['language']);

$sql = "
    INSERT INTO articles (art_name, art_content, art_lang)
    VALUES ('$title', '$content', '$language')
";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "id" => $conn->insert_id]);
} else {
    echo json_encode(["error" => $conn->error]);
}

$conn->close();
