<?php
/**
 * Book Entry Service - AI/OCR Integration
 * Simplified to use Google Gemini API directly when local services are unavailable.
 */

require_once __DIR__ . '/../../includes/config.php';

class BookEntryService {
    
    private $useLocalServices;
    private $fallbackEnabled;
    private $geminiKey;
    private $geminiModel = 'gemini-1.5-flash';
    private $geminiEndpoint = 'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent';
    
    public function __construct() {
        // Default settings
        $this->useLocalServices = false;
        $this->fallbackEnabled = true;
        
        // Gemini API key from config
        $this->geminiKey = defined('GEMINI_API_KEY_CONST') ? GEMINI_API_KEY_CONST : getenv('GEMINI_API_KEY');
    }

    /**
     * Preprocess image to enhance OCR readability using GD
     */
    private function preprocessImage($imagePath) {
        if (!function_exists('imagecreatefromjpeg')) return $imagePath;

        $info = getimagesize($imagePath);
        $mime = $info['mime'];

        switch ($mime) {
            case 'image/jpeg': $img = imagecreatefromjpeg($imagePath); break;
            case 'image/png': $img = imagecreatefrompng($imagePath); break;
            case 'image/gif': $img = imagecreatefromgif($imagePath); break;
            case 'image/webp': $img = imagecreatefromwebp($imagePath); break;
            default: return $imagePath;
        }

        if (!$img) return $imagePath;

        // 1. Grayscale
        imagefilter($img, IMG_FILTER_GRAYSCALE);
        // 2. High Contrast
        imagefilter($img, IMG_FILTER_CONTRAST, -20);
        // 3. Sharpen (approximate with small blur and subtle diff)
        imagefilter($img, IMG_FILTER_BRIGHTNESS, 10);

        $tempPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'proc_' . basename($imagePath);
        imagejpeg($img, $tempPath, 90);
        imagedestroy($img);

        return $tempPath;
    }

    /**
     * Enrich data using Open Library API (100% Free)
     */
    public function enrichWithOpenLibrary($isbn) {
        if (empty($isbn)) return null;
        
        $isbn = preg_replace('/[^0-9X]/i', '', $isbn);
        $url = "https://openlibrary.org/api/books?bibkeys=ISBN:{$isbn}&format=json&jscmd=data";
        
        try {
            $response = $this->curlRequest($url, 'GET');
            $data = json_decode($response, true);
            $key = "ISBN:{$isbn}";
            
            if (isset($data[$key])) {
                $book = $data[$key];
                return [
                    'title' => $book['title'] ?? null,
                    'author' => $book['authors'][0]['name'] ?? null,
                    'publisher' => $book['publishers'][0]['name'] ?? null,
                    'pages' => $book['number_of_pages'] ?? null,
                    'description' => $book['excerpts'][0]['text'] ?? ($book['notes'] ?? null),
                    'subjects' => array_map(function($s) { return $s['name']; }, $book['subjects'] ?? [])
                ];
            }
        } catch (Exception $e) {
            error_log("Open Library Enrichment Failed: " . $e->getMessage());
        }
        return null;
    }

    
    /**
     * Main method to process automated (image) or manual (text) entry
     */
    public function processEntry($input, $mode = 'manual') {
        try {
            if ($mode === 'auto') {
                return $this->processAutomated($input);
            } else {
                return $this->processManual($input);
            }
        } catch (Exception $e) {
            error_log("BookEntryService::processEntry() Error: " . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }
    
    /**
     * Mode A: Automated (Images -> AI)
     */
    public function processAutomated($imagePaths) {
        if (!is_array($imagePaths)) {
            $imagePaths = [$imagePaths];
        }
        
        $mainImagePath = $imagePaths[0] ?? null;
        if (!$mainImagePath || !file_exists($mainImagePath)) {
            return ['error' => 'No valid image files found'];
        }

        if ($this->geminiKey) {
            // Apply Pre-processing to improve Gemini's Vision focus
            $processedPaths = [];
            foreach ($imagePaths as $path) {
                $processedPaths[] = $this->preprocessImage($path);
            }
            
            $result = $this->analyzeWithGemini($processedPaths, "");
            
            // Post-cleanup of temp files
            foreach ($processedPaths as $path) {
                if (strpos($path, 'proc_') !== false) @unlink($path);
            }

            // Optional: If Gemini found an ISBN, enrich it further
            if (!empty($result['isbn'])) {
                $extra = $this->enrichWithOpenLibrary($result['isbn']);
                if ($extra) {
                    $result['open_library_data'] = $extra;
                }
            }

            return $result;
        }

        
        return [
            'success' => false,
            'error' => 'Gemini API key not configured'
        ];
    }
    
    /**
     * Mode B: Manual (Text -> AI)
     */
    public function processManual($userInput) {
        if (empty(trim($userInput))) {
            return ['error' => 'User input is required'];
        }
        
        if ($this->geminiKey) {
            return $this->analyzeWithGemini(null, $userInput, true);
        }
        
        return [
            'success' => false,
            'error' => 'Gemini API key not configured'
        ];
    }
    
    /**
     * Gemini AI Analysis
     */
    private function analyzeWithGemini($imagePaths = null, $contextText = "", $isManualMode = false) {
        if (empty($this->geminiKey)) {
            return ['error' => 'Gemini API key not configured'];
        }
        
        $prompt = $this->buildPrompt($contextText, $isManualMode);
        $parts = [['text' => $prompt]];
        
        if ($imagePaths) {
            if (!is_array($imagePaths)) $imagePaths = [$imagePaths];
            foreach ($imagePaths as $path) {
                if (file_exists($path)) {
                    $imageData = base64_encode(file_get_contents($path));
                    $mime = $this->detectMimeType($path);
                    $parts[] = [
                        'inline_data' => [
                            'mime_type' => $mime,
                            'data' => $imageData
                        ]
                    ];
                }
            }
        }
        
        $body = [
            'contents' => [['parts' => $parts]],
            'generationConfig' => [
                'temperature' => 0.1
            ]
        ];
        
        $url = "https://generativelanguage.googleapis.com/v1beta/models/" . $this->geminiModel . ":generateContent?key=" . rawurlencode($this->geminiKey);
        
        try {
            $response = $this->curlRequest($url, 'POST', [
                'Content-Type: application/json'
            ], json_encode($body));
            
            return $this->parseGeminiResponse($response);
            
        } catch (Exception $e) {
            error_log("Gemini API Error: " . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }
    
    private function curlRequest($url, $method = 'GET', $headers = [], $data = null) {
        if (function_exists('curl_init')) {
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => $method,
                CURLOPT_TIMEOUT => 90,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT => 'HamroPustak/1.0'
            ]);
            
            if (!empty($headers)) curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            if ($data) curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode >= 400) {
                throw new Exception("HTTP Error ($httpCode): $response");
            }
            
            return $response;
        } else if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // Windows PowerShell Fallback for restricted environments (no cURL/OpenSSL)
            $tempFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'hp_req_' . uniqid() . '.json';
            file_put_contents($tempFile, $data);
            
            $psHeaders = [];
            foreach ($headers as $h) {
                if (strpos($h, ':') !== false) {
                    list($key, $val) = explode(':', $h, 2);
                    $psHeaders[] = sprintf("'%s'='%s'", trim($key), trim($val));
                }
            }
            $headersStr = !empty($psHeaders) ? "@{" . implode('; ', $psHeaders) . "}" : "@{ 'User-Agent' = 'HamroPustak/1.0' }";
            
            // Construct PS command with minimal escaping issues
            $psCommand = "powershell -ExecutionPolicy Bypass -NoProfile -Command \"& { " .
                "\$ErrorActionPreference = 'Stop'; " .
                "\$url = '$url'; " .
                "\$headers = $headersStr; " .
                "try { " .
                "\$v = Invoke-WebRequest -Uri \$url -Method 'POST' -Headers \$headers -ContentType 'application/json' -InFile '$tempFile' -UseBasicParsing; " .
                "Write-Host -NoNewline \$v.Content; " .
                "} catch { " .
                "\$err = \$_.Exception.Message; " .
                "if (\$_.Exception.InnerException -and \$_.Exception.InnerException.Response) { " .
                "\$r = New-Object System.IO.StreamReader(\$_.Exception.InnerException.Response.GetResponseStream()); " .
                "\$err += ' -> ' + \$r.ReadToEnd(); " .
                "} " .
                "Write-Host -NoNewline 'ERROR: ' \$err; " .
                "exit 1; " .
                "} " .
                "}\" 2>&1";

            $response = shell_exec($psCommand);
            @unlink($tempFile);

            if (!$response || strpos($response, 'ERROR:') !== false) {
                $msg = $response ?: "No response from PowerShell bridge";
                throw new Exception("AI connectivity failed: " . trim($msg));
            }

            return $response;
        } else {
            throw new Exception("System Error: No networking capability detected (cURL/OpenSSL/PowerShell).");
        }
    }
    
    private function parseGeminiResponse($response) {
        $json = json_decode($response, true);
        if (!$json) return ['error' => 'Invalid JSON response from AI'];
        if (isset($json['error'])) return ['error' => 'Gemini API Error: ' . ($json['error']['message'] ?? 'Unknown')];
        
        if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
            $text = $json['candidates'][0]['content']['parts'][0]['text'];
            $text = str_replace(['```json', '```'], '', $text);
            $result = json_decode($text, true);
            if ($result) return $result;
            return ['error' => 'Failed to parse extracted JSON', 'raw' => $text];
        }
        return ['error' => 'No content generated'];
    }
    
    private function detectMimeType($imagePath) {
        if (function_exists('getimagesize')) {
            $info = @getimagesize($imagePath);
            if ($info && isset($info['mime'])) return $info['mime'];
        }
        $ext = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
        $mimeTypes = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
        return $mimeTypes[$ext] ?? 'image/jpeg';
    }
    
    private function buildPrompt($contextText, $isManualMode) {
        return <<<EOT
Identify Title, Author, Publisher, Language, Edition, and Price from the images or text provided.
Respond only in JSON format.

OUTPUT JSON:
{
  "title": "string",
  "author": "string",
  "publisher": "string",
  "language": "string",
  "edition": "string",
  "isbn": "string (extract ISBN if visible/barcode)",
  "description": "string (brief summary in English)",
  "price_estimate_npr": float,
  "keywords": ["tag1", "tag2"]
}
EOT;
    }

    public function testConnection() {
        return [
            'curl_available' => function_exists('curl_init'),
            'api_key_configured' => !empty($this->geminiKey),
            'status' => !empty($this->geminiKey) ? 'success' : 'error'
        ];
    }
}
