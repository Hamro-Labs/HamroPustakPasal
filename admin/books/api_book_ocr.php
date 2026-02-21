<?php
/**
 * admin/api_book_ocr.php - AJAX handler for AI Book Extraction
 * Supports multiple images (e.g. front and back covers)
 */
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_once 'services/BookEntryService.php';

header('Content-Type: application/json');

if (!is_admin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'POST method required']);
    exit;
}

try {
    $service = new BookEntryService();
    $uploadedFiles = [];
    $tempPaths = [];

    // Check if multiple files are uploaded under 'source_images[]' or single 'source_images'
    $files = $_FILES['source_images'] ?? null;

    if (!$files) {
        throw new Exception("No images provided for scanning.");
    }

    // Normalize $_FILES structure
    if (is_array($files['name'])) {
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $tempPaths[] = $files['tmp_name'][$i];
            }
        }
    } else {
        if ($files['error'] === UPLOAD_ERR_OK) {
            $tempPaths[] = $files['tmp_name'];
        }
    }

    if (empty($tempPaths)) {
        throw new Exception("No valid image files received.");
    }

    // Process with AI service
    $result = $service->processAutomated($tempPaths);

    if (isset($result['error'])) {
        echo json_encode(['success' => false, 'message' => $result['error']]);
    } else {
        echo json_encode(['success' => true, 'data' => $result]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
