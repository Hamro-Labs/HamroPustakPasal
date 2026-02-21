<?php
/**
 * admin/text_extractor.php - Premium Text Extraction Tool
 */
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_once 'services/TextExtractorService.php';

require_admin();

$extracted_text = "";
$error = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['source_image'])) {
    try {
        $service = new TextExtractorService();
        $file = $_FILES['source_image'];
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("File upload failed.");
        }

        $tempPath = $file['tmp_name'];
        $result = $service->extractRawText($tempPath);

        if (isset($result['success']) && $result['success']) {
            $extracted_text = $result['text'];
            $status = "Extraction complete!";
        } else {
            $error = $result['error'] ?? "Failed to extract text.";
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$page_title = "AI Text Extractor";
include '../includes/header.php';
?>

<div class="main-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="content-area mt-5 pt-3">
        <div class="container-fluid">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-white mb-1">AI Text Extractor</h2>
                    <p class="text-muted">Extract and collect text from images using advanced AI</p>
                </div>
            </div>

            <div class="row">
                <!-- Upload Section -->
                <div class="col-lg-5">
                    <div class="card bg-dark border-secondary shadow-lg mb-4" style="border-radius: 20px; background: rgba(15, 23, 42, 0.6) !important; backdrop-filter: blur(10px);">
                        <div class="card-body p-4">
                            <h5 class="text-white mb-3"><i class="fas fa-file-upload me-2 text-primary"></i>Upload Image</h5>
                            
                            <form action="" method="POST" enctype="multipart/form-data" id="extractionForm">
                                <div class="upload-zone p-5 mb-3 text-center border border-2 border-dashed border-secondary rounded-4" 
                                     id="dropZone" style="cursor: pointer; transition: all 0.3s;">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                    <h6 class="text-white">Click or Drag & Drop Image</h6>
                                    <p class="text-muted small">Supports JPG, PNG, WEBP (Max 10MB)</p>
                                    <input type="file" name="source_image" id="fileInput" hidden accept="image/*" required>
                                </div>
                                
                                <div id="previewContainer" class="mb-3" style="display: none;">
                                    <img id="imagePreview" src="#" alt="Preview" class="img-fluid rounded-3 border border-secondary shadow">
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold" id="extractBtn">
                                    <i class="fas fa-magic me-2"></i>Start Extraction
                                </button>
                            </form>
                        </div>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger border-0 rounded-3 shadow">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($status): ?>
                        <div class="alert alert-success border-0 rounded-3 shadow">
                            <i class="fas fa-check-circle me-2"></i><?php echo $status; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Result Section -->
                <div class="col-lg-7">
                    <div class="card bg-dark border-secondary shadow-lg h-100" style="border-radius: 20px; background: rgba(15, 23, 42, 0.6) !important; backdrop-filter: blur(10px);">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="text-white mb-0"><i class="fas fa-file-alt me-2 text-success"></i>Extracted Text</h5>
                                <button class="btn btn-outline-light btn-sm rounded-pill px-3" onclick="copyText()">
                                    <i class="fas fa-copy me-1"></i>Copy
                                </button>
                            </div>

                            <textarea class="form-control bg-transparent text-white border-secondary flex-grow-1" 
                                      id="resultArea" style="min-height: 400px; font-family: 'Courier New', monospace; resize: none;" 
                                      placeholder="Extracted text will appear here..."><?php echo htmlspecialchars($extracted_text); ?></textarea>
                            
                            <div class="mt-3 text-muted small">
                                <i class="fas fa-info-circle me-1"></i>You can edit the text directly if needed.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="position-fixed top-0 start-0 w-100 h-100 d-none" 
     style="background: rgba(0,0,0,0.8); z-index: 9999; backdrop-filter: blur(5px);">
    <div class="d-flex flex-column justify-content-center align-items-center h-100">
        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
        <h4 class="text-white fw-bold">AI is extracting text...</h4>
        <p class="text-muted">This may take a few seconds</p>
    </div>
</div>

<style>
.upload-zone:hover {
    background: rgba(139, 92, 246, 0.05);
    border-color: #8b5cf6 !important;
}
.upload-zone.active {
    background: rgba(139, 92, 246, 0.1);
    border-color: #8b5cf6 !important;
}
#resultArea::-webkit-scrollbar {
    width: 6px;
}
#resultArea::-webkit-scrollbar-track {
    background: transparent;
}
#resultArea::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
}
#resultArea:focus {
    box-shadow: none;
    border-color: #8b5cf6;
}
</style>

<script>
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('fileInput');
const previewContainer = document.getElementById('previewContainer');
const imagePreview = document.getElementById('imagePreview');
const extractionForm = document.getElementById('extractionForm');
const loadingOverlay = document.getElementById('loadingOverlay');

dropZone.addEventListener('click', () => fileInput.click());

dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('active');
});

dropZone.addEventListener('dragleave', () => dropZone.classList.remove('active'));

dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('active');
    if (e.dataTransfer.files.length) {
        fileInput.files = e.dataTransfer.files;
        handlePreview(e.dataTransfer.files[0]);
    }
});

fileInput.addEventListener('change', (e) => {
    if (e.target.files.length) {
        handlePreview(e.target.files[0]);
    }
});

function handlePreview(file) {
    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.src = e.target.result;
            previewContainer.style.display = 'block';
            dropZone.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}

extractionForm.addEventListener('submit', () => {
    loadingOverlay.classList.remove('d-none');
});

function copyText() {
    const area = document.getElementById('resultArea');
    area.select();
    document.execCommand('copy');
    Swal.fire({
        icon: 'success',
        title: 'Copied',
        text: 'Text copied to clipboard!',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000
    });
}
</script>

<?php include '../includes/footer.php'; ?>
