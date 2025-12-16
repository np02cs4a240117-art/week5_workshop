<?php

function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(',', $string);
    $cleaned = [];
    foreach ($skills as $skill) {
        $skill = trim($skill);
        if (!empty($skill)) {
            $cleaned[] = ucfirst(strtolower($skill));
        }
    }
    return $cleaned;
}

function saveStudent($name, $email, $skillsArray) {
    $line = $name . '|' . $email . '|' . implode(',', $skillsArray) . PHP_EOL;
    return file_put_contents('students.txt', $line, FILE_APPEND | LOCK_EX);
}

function uploadPortfolioFile($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload error: ' . $file['error']);
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new Exception('File too large. Max 2MB allowed.');
    }

    $allowed = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!array_key_exists($ext, $allowed)) {
        throw new Exception('Invalid file type. Only PDF, JPG, PNG allowed.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if ($mime !== $allowed[$ext]) {
        throw new Exception('File MIME type mismatch.');
    }

    if (!is_dir('uploads')) {
        mkdir('uploads', 0755, true);
    }

    $newName = uniqid('portfolio_') . '.' . $ext;
    $target = 'uploads/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new Exception('Failed to move uploaded file.');
    }

    return $newName; 
}
?>