<?php
/**
 * Handles a product image upload from $_FILES.
 *
 * @param string      $fieldName     Name of the file input field.
 * @param string|null $existingImage Current image filename (used as fallback / to delete on replace).
 * @return array ['success' => bool, 'filename' => string|null, 'error' => string|null]
 */
function handleProductImageUpload(string $fieldName, ?string $existingImage = null): array
{
    // No file selected — keep existing image, not an error.
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => $existingImage, 'error' => null];
    }

    $file = $_FILES[$fieldName];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => $existingImage, 'error' => 'Upload failed. Please try again.'];
    }

    // Limit size to 5MB
    $maxBytes = 5 * 1024 * 1024;
    if ($file['size'] > $maxBytes) {
        return ['success' => false, 'filename' => $existingImage, 'error' => 'Image is too large (max 5MB).'];
    }

    // Verify it's actually an image and get its real type
    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        return ['success' => false, 'filename' => $existingImage, 'error' => 'File is not a valid image.'];
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    $mime = $imageInfo['mime'];
    if (!isset($allowedMime[$mime])) {
        return ['success' => false, 'filename' => $existingImage, 'error' => 'Only JPG, PNG, WEBP or GIF images are allowed.'];
    }

    $ext = $allowedMime[$mime];
    $newFilename = uniqid('product_', true) . '.' . $ext;
    $uploadDir = __DIR__ . '/../assets/images/products/';
    $destination = $uploadDir . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'filename' => $existingImage, 'error' => 'Could not save the uploaded image.'];
    }

    // Clean up the old image file if we're replacing one
    if ($existingImage && $existingImage !== 'no-image.png') {
        $oldPath = $uploadDir . $existingImage;
        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
    }

    return ['success' => true, 'filename' => $newFilename, 'error' => null];
}

/**
 * Returns the public URL path for a product image, or null if it should
 * fall back to the CSS placeholder box.
 */
function productImageUrl(?string $filename, string $prefix = ''): ?string
{
    if (empty($filename) || $filename === 'no-image.png') {
        return null;
    }
    return $prefix . 'assets/images/products/' . rawurlencode($filename);
}
