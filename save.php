<?php
$newsFile = "news.json";
$uploadDir = "uploads/";

if (!file_exists($newsFile)) {
    file_put_contents($newsFile, "[]");
}

$news = json_decode(file_get_contents($newsFile), true);

$title = $_POST["title"];
$content = $_POST["content"];
$imagePath = "";

if (!empty($_FILES["image"]["name"])) {
    $fileName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetPath = $uploadDir . $fileName;
    move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath);
    $imagePath = $targetPath;
}

$new = [
    "id" => count($news) + 1,
    "title" => $title,
    "content" => $content,
    "image" => $imagePath,
    "date" => date("Y-m-d H:i:s")
];

$news[] = $new;

file_put_contents($newsFile, json_encode($news, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

echo "Новость сохранена!";
?>