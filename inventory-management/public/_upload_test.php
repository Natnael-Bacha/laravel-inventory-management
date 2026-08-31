<?php
// Temp upload diagnostics (delete after testing)
header('Content-Type: application/json');
$result = [
    'upload_max_filesize' => ini_get('upload_max_filesize'),
    'post_max_size' => ini_get('post_max_size'),
    'upload_tmp_dir' => ini_get('upload_tmp_dir'),
    'sys_temp' => sys_get_temp_dir(),
];

if (!empty($_FILES)) {
    $file = $_FILES['test'];
    $result['upload_error'] = $file['error'];
    $result['upload_error_msg'] = match ($file['error']) {
        UPLOAD_ERR_OK => 'OK',
        UPLOAD_ERR_INI_SIZE => 'INI_SIZE',
        UPLOAD_ERR_NO_TMP_DIR => 'NO_TMP_DIR',
        UPLOAD_ERR_CANT_WRITE => 'CANT_WRITE',
        UPLOAD_ERR_NO_FILE => 'NO_FILE',
        default => 'ERR_' . $file['error'],
    };
    $result['size'] = $file['size'] ?? null;
    $result['is_uploaded'] = is_uploaded_file($file['tmp_name'] ?? '') ? 'yes' : 'no';
}

echo json_encode($result);
