<?php

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_DIR_IMAGES', UPLOAD_DIR . 'images/');
define('UPLOAD_DIR_TEXTS',  UPLOAD_DIR . 'texts/');

function handleFileUpload(mysqli $mysqli, array $file, string $caption, string $uploadedBy = 'admin'): array {
    $allowedImages = ['image/jpeg','image/png','image/gif','image/webp'];
    $allowedTexts  = ['text/plain','application/pdf'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'msg' => 'Помилка завантаження файлу (код ' . $file['error'] . ').'];
    }

    $mime = mime_content_type($file['tmp_name']);
    if (in_array($mime, $allowedImages)) {
        $type    = 'image';
        $destDir = UPLOAD_DIR_IMAGES;
    } elseif (in_array($mime, $allowedTexts)) {
        $type    = 'text';
        $destDir = UPLOAD_DIR_TEXTS;
    } else {
        return ['ok' => false, 'msg' => 'Недозволений тип файлу: ' . htmlspecialchars($mime)];
    }

    $ext        = pathinfo($file['name'], PATHINFO_EXTENSION);
    $stored     = uniqid('f_', true) . '.' . strtolower($ext);
    $destPath   = $destDir . $stored;

    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['ok' => false, 'msg' => 'Не вдалося перемістити файл.'];
    }

    $stmt = $mysqli->prepare(
        "INSERT INTO media_files (original_name, stored_name, file_type, caption, uploaded_by)
         VALUES (?, ?, ?, ?, ?)"
    );
    $original = $file['name'];
    $stmt->bind_param('sssss', $original, $stored, $type, $caption, $uploadedBy);
    $stmt->execute();
    $stmt->close();

    return ['ok' => true, 'msg' => 'Файл «' . htmlspecialchars($original) . '» успішно завантажено.'];
}
