<?php
/**
 * admin/description.php
 * Helper to generate book content (Descriptions, Keywords, Titles)
 * Uses smart templates to simulate AI generation.
 * Stores template numbers in database for true sequential selection
 */

session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';
$title = trim($_GET['title'] ?? '');
$author = trim($_GET['author'] ?? '');
$lang = $_GET['lang'] ?? 'en';
$category = trim($_GET['category'] ?? '');

// Allow suggest_titles without title
if (empty($title) && $action !== 'suggest_titles') {
    echo json_encode(['success' => false, 'message' => 'Title is required']);
    exit;
}

try {
    switch ($action) {
        case 'generate_description':
            $result = generateDescription($title, $author, $lang, $category);
            echo json_encode(['success' => true, 'description' => $result['description'], 'template_used' => $result['template_used'], 'next_template' => $result['next_template']]);
            break;

        case 'generate_keywords':
            $keywords = generateKeywords($title, $author, $category);
            echo json_encode(['success' => true, 'keywords' => $keywords]);
            break;

        case 'suggest_titles':
            $titles = suggestTitles($author, $category);
            echo json_encode(['success' => true, 'titles' => $titles]);
            break;

        case 'get_template_info':
            $info = getTemplateInfo($conn);
            echo json_encode(['success' => true, 'info' => $info]);
            break;

        case 'reset_template_counter':
            $result = resetTemplateCounter($conn);
            echo json_encode(['success' => true, 'message' => $result['message'], 'new_template' => $result['new_template']]);
            break;

        case 'set_template_number':
            $templateNumber = intval($_GET['template'] ?? 1);
            $result = setTemplateNumber($conn, $templateNumber);
            if ($result['success']) {
                echo json_encode(['success' => true, 'message' => $result['message'], 'template_set' => $result['template_set']]);
            } else {
                echo json_encode(['success' => false, 'message' => $result['message']]);
            }
            break;

        case 'get_usage_stats':
            $stats = getTemplateUsageStats($conn);
            echo json_encode(['success' => true, 'stats' => $stats]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

// --- Helper Functions ---

function getCurrentUserId() {
    // Get user ID from session or authentication
    if (isset($_SESSION['user_id'])) {
        return $_SESSION['user_id'];
    }
    // Default to admin user ID if not set
    return 1;
}

function getCurrentTemplateNumber($conn) {
    $userId = getCurrentUserId();
    
    try {
        // Check if template_tracker table exists
        $checkTable = $conn->query("SHOW TABLES LIKE 'template_tracker'");
        if ($checkTable->num_rows === 0) {
            // Create table if it doesn't exist
            $conn->query("CREATE TABLE IF NOT EXISTS template_tracker (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL,
                current_template INT DEFAULT 1,
                total_uses INT DEFAULT 0,
                last_used TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_user (user_id)
            )");
        }
        
        $stmt = $conn->prepare("SELECT current_template FROM template_tracker WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['current_template'];
        } else {
            // Initialize for new user
            $stmt = $conn->prepare("INSERT INTO template_tracker (user_id, current_template, total_uses) VALUES (?, 1, 0)");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            return 1;
        }
    } catch (Exception $e) {
        // Fallback to session if DB fails
        if (!isset($_SESSION['template_counter_db'])) {
            $_SESSION['template_counter_db'] = 1;
        }
        return $_SESSION['template_counter_db'];
    }
}

function updateTemplateNumber($conn, $newTemplate) {
    $userId = getCurrentUserId();
    
    try {
        // Update current template and increment total uses
        $stmt = $conn->prepare("UPDATE template_tracker SET current_template = ?, total_uses = total_uses + 1 WHERE user_id = ?");
        $stmt->bind_param("ii", $newTemplate, $userId);
        $stmt->execute();
        
        // If no rows affected, insert new record
        if ($conn->affected_rows === 0) {
            $stmt = $conn->prepare("INSERT INTO template_tracker (user_id, current_template, total_uses) VALUES (?, ?, 1)");
            $stmt->bind_param("ii", $userId, $newTemplate);
            $stmt->execute();
        }
        
        return true;
    } catch (Exception $e) {
        // Fallback to session
        $_SESSION['template_counter_db'] = $newTemplate;
        return true;
    }
}

function logTemplateUsage($conn, $templateNumber, $title, $author, $category, $language) {
    $userId = getCurrentUserId();
    
    try {
        // Check if template_history table exists
        $checkTable = $conn->query("SHOW TABLES LIKE 'template_history'");
        if ($checkTable->num_rows === 0) {
            // Create table if it doesn't exist
            $conn->query("CREATE TABLE IF NOT EXISTS template_history (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL,
                template_number INT NOT NULL,
                book_title VARCHAR(255),
                book_author VARCHAR(255),
                category VARCHAR(100),
                language VARCHAR(10),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_user_template (user_id, template_number),
                INDEX idx_created_at (created_at)
            )");
        }
        
        $stmt = $conn->prepare("INSERT INTO template_history (user_id, template_number, book_title, book_author, category, language) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissss", $userId, $templateNumber, $title, $author, $category, $language);
        $stmt->execute();
        return true;
    } catch (Exception $e) {
        // Log to session if DB fails
        if (!isset($_SESSION['template_history_db'])) {
            $_SESSION['template_history_db'] = [];
        }
        $_SESSION['template_history_db'][] = [
            'template_number' => $templateNumber,
            'book_title' => $title,
            'book_author' => $author,
            'category' => $category,
            'language' => $language,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        return true;
    }
}

function generateDescription($title, $author, $lang, $cat) {
    global $conn;
    
    // ================= ENGLISH TEMPLATES =================
    $en_templates = [
        // TEMPLATE 1: Complete Solution Focus
        "SPECIALIZED LOK SEWA PREPARATION: \"$title\" by $author provides a complete solution for $cat section of Nepal's Public Service Commission examinations. This comprehensive guide features updated syllabus coverage, previous years' question analysis (2015-2023), and strategic answering techniques. Includes chapter-wise practice sets, model questions, and time management strategies specifically designed for Lok Sewa exam patterns. Perfect for both first-time aspirants and repeaters aiming for officer-level positions. Backed by success statistics from candidates who secured top ranks using this material.",
        
        // TEMPLATE 2: Topic-wise Mastery Approach  
        "TOPIC-WISE MASTERY FOR LOK SEWA: Expert author $author presents \"$title\" - a systematic approach to mastering $cat for competitive exams. Each chapter begins with basic concepts and progresses to advanced applications as per PSC requirements. Features include: important formulas, memory techniques, frequently asked questions (FAQ), common mistakes to avoid, and comparative analysis of similar topics. Special focus on recent trends in Lok Sewa examinations including case studies and scenario-based questions. Ideal for intensive preparation during the crucial last 3 months before exams.",
        
        // TEMPLATE 3: Practical Application Focus
        "PRACTICAL LOK SEWA GUIDE: \"$title\" bridges theoretical knowledge and practical examination skills for $cat section. Authored by $author, a seasoned Lok Sewa trainer with 15+ years experience. This book offers: step-by-step solution methods, shortcut techniques for faster calculation, 500+ practice questions with detailed explanations, and mock test papers simulating actual exam environment. Includes special sections on English and Nepali medium differences, and how to approach questions from administrative, technical, and non-technical service perspectives. Trusted by coaching institutes across Nepal.",
        
        // TEMPLATE 4: Comprehensive Coverage
        "DEFINITIVE LOK SEWA RESOURCE: $author's \"$title\" stands as the most comprehensive reference for $cat preparation. Covers fundamental concepts to advanced topics with PSC-specific emphasis. Unique features: Previous 10 years' question distribution analysis, weightage of topics, expected questions for upcoming exams, and separate sections for different service groups (Gazetted, Non-Gazetted, Technical). Includes digital supplement with video explanations, additional practice sets, and mobile app access. Recommended by successful candidates who secured positions in Ministries, Departments, and Constitutional Bodies.",
        
        // TEMPLATE 5: Strategic Preparation
        "STRATEGIC LOK SEWA PREPARATION: This expertly crafted guide \"$title\" by $author provides winning strategies for $cat section. Focuses on: examination psychology, stress management during preparation, optimal study schedules, revision techniques, and answer writing skills for maximum marks. Contains special chapters on interview preparation, document verification process, and post-selection procedures. Updated with latest Public Service Commission rules, regulations, and examination patterns (as per 2024 amendments). Essential for serious candidates targeting top 10 positions in competitive exams."
    ];
    
    // ================= NEPALI TEMPLATES =================
    $np_templates = [
        // TEMPLATE 1: Comprehensive Guide
        "विशेष लोक सेवा तयारी: $author द्वारा लिखित \"$title\" ले $cat विषयको लागि सम्पूर्ण लोक सेवा आयोग तयारी समाधान प्रदान गर्दछ। यस गाइडमा अद्यावधिक पाठ्यक्रम, २०१५-२०२३ सम्मका प्रश्नहरूको विश्लेषण, र रणनीतिक उत्तर लेखन तरिकाहरू समावेश छन्। प्रत्येक अध्यायमा अभ्यास सेट, मोडेल प्रश्नहरू, र लोक सेवा परीक्षाको समय व्यवस्थापन तरिकाहरू दिइएको छ। नयाँ उम्मेदवार र दोहोर्याउने उम्मेदवार दुवैका लागि उपयुक्त। यो पुस्तक प्रयोग गरी उच्च स्थान प्राप्त गर्न सफल उम्मेदवारहरूको तथ्याङ्कसहित।",
        
        // TEMPLATE 2: Topic-wise Mastery
        "विषयवार महारत लोक सेवा: अनुभवी लेखक $author को \"$title\" ले $cat विषयलाई प्रभावकारी ढंगले सिक्ने र सम्झने तरिका सिकाउँछ। प्रत्येक खण्ड आधारभूत अवधारणाबाट सुरु भएर लोक सेवा आयोगको आवश्यकताअनुसार उन्नत स्तरसम्म पुग्दछ। विशेषता: महत्वपूर्ण सूत्रहरू, सम्झने तरिकाहरू, बारम्बार सोधिने प्रश्नहरू, गल्ती नगर्ने उपायहरू, र समान विषयहरूको तुलनात्मक अध्ययन। लोक सेवा परीक्षाको नयाँ प्रवृत्ति, केस स्टडी, र परिस्थिति-आधारित प्रश्नहरूमा विशेष जोड। परीक्षाको अन्तिम ३ महिनाको गहन तयारीका लागि उत्तम।",
        
        // TEMPLATE 3: Practical Application
        "प्रायोगिक लोक सेवा गाइड: \"$title\" ले सैद्धान्तिक ज्ञान र व्यावहारिक परीक्षा कौशल बीचको खाडल मेटाउँदै $cat विषयको सम्पूर्ण जानकारी दिन्छ। १५+ वर्ष अनुभव भएको लोक सेवा प्रशिक्षक $author द्वारा लिखित। विशेषता: चरणबद्ध समाधान विधिहरू, छिटो गणनाका लागि शर्टकट तरिकाहरू, ५००+ विस्तृत व्याख्या सहितका अभ्यास प्रश्नहरू, र वास्तविक परीक्षा जस्तै मोक टेस्ट पेपरहरू। अंग्रेजी र नेपाली माध्यमको भिन्नता, र प्रशासनिक, प्राविधिक, र गैर-प्राविधिक सेवाका प्रश्नहरूको समाधान गर्ने तरिका समावेश। नेपालभरिका कोचिङ संस्थाहरूद्वारा सिफारिस गरिएको।",
        
        // TEMPLATE 4: Complete Resource
        "सम्पूर्ण लोक सेवा स्रोत: $author को \"$title\" $cat विषयको तयारीका लागि सबैभन्दा व्यापक सन्दर्भ सामग्री हो। आधारभूत अवधारणाबाट सुरु गरी लोक सेवा आयोगको आवश्यकताअनुसार उन्नत विषयहरू समावेश गरिएको छ। अनूठा विशेषता: पछिल्लो १० वर्षका प्रश्नहरूको वितरण विश्लेषण, विषयहरूको महत्व, आगामी परीक्षाका लागि सम्भावित प्रश्नहरू, र विभिन्न सेवा समूहका लागि छुट्टाछुट्टै खण्डहरू (गजेटेड, नन-गजेटेड, प्राविधिक)। डिजिटल सामग्री: भिडियो व्याख्या, थप अभ्यास सेटहरू, र मोबाइल एप एक्सेस। मन्त्रालय, विभाग, र संवैधानिक निकायमा नियुक्ति पाएका सफल उम्मेदवारहरूद्वारा सिफारिस गरिएको।",
        
        // TEMPLATE 5: Strategy Focused
        "रणनीतिक लोक सेवा तयारी: $author द्वारा विशेषज्ञतापूर्वक तयार पारिएको \"$title\" ले $cat विषयका लागि जित्ने रणनीतिहरू प्रदान गर्दछ। केन्द्रित विषयहरू: परीक्षा मनोविज्ञान, तयारीको समयमा तनाव व्यवस्थापन, उत्तम अध्ययन समयतालिका, दोहोर्याउने तरिकाहरू, र अधिकतम अङ्क प्राप्त गर्न उत्तर लेखन कौशल। साक्षात्कार तयारी, कागजात प्रमाणीकरण प्रक्रिया, र चयन पश्चातको प्रक्रियाहरूको लागि विशेष खण्डहरू समावेश। लोक सेवा आयोगको नयाँ नियमहरू, विनियमहरू, र परीक्षा ढाँचा (२०२४ संशोधन अनुसार) सँग अद्यावधिक। प्रतिस्पर्धात्मक परीक्षामा टप १० स्थान लक्ष्य गर्ने गम्भीर उम्मेदवारहरूका लागि आवश्यक।"
    ];
    
    // ================= DATABASE-BASED TEMPLATE SELECTION =================
    // Get current template number from database
    $currentTemplate = getCurrentTemplateNumber($conn);
    
    // Ensure template number is between 1-5
    $templateIndex = ($currentTemplate - 1) % 5;  // Convert to 0-based index
    
    // Prepare description based on language
    $desc = "";
    
    if ($lang == 'en') {
        $desc = $en_templates[$templateIndex];
    } elseif ($lang == 'np') {
        $desc = $np_templates[$templateIndex];
    } else {
        // Mixed: English first, then Nepali
        $desc = $en_templates[$templateIndex] . "\n\n" . $np_templates[$templateIndex];
    }
    
    // Calculate next template number
    $nextTemplate = ($currentTemplate % 5) + 1;
    
    // Update database with next template number
    updateTemplateNumber($conn, $nextTemplate);
    
    // Log this template usage to history
    logTemplateUsage($conn, $currentTemplate, $title, $author, $cat, $lang);
    
    return [
        'description' => $desc,
        'template_used' => $currentTemplate,
        'next_template' => $nextTemplate
    ];
}

function generateKeywords($title, $author, $category) {
    // Extract keywords from title, author, and category
    $allWords = $title . ' ' . $author . ' ' . $category;
    $words = explode(' ', $allWords);
    
    $keywords = [];
    foreach ($words as $w) {
        // Clean the word (remove punctuation)
        $cleanWord = preg_replace('/[^\w\s]/', '', $w);
        if (strlen(trim($cleanWord)) > 2) {
            $keywords[] = ucfirst(strtolower(trim($cleanWord)));
        }
    }
    
    // Lok Sewa specific keywords (English and Nepali)
    $loksewa_keywords = [
        // English Keywords
        "Lok Sewa", "Public Service Commission", "PSC Nepal", "Government Job",
        "Competitive Exam", "Lok Sewa Preparation", "Officer Level", "Gazetted Officer",
        "Non-Gazetted", "Technical Service", "Administrative Service", 
        "Model Questions", "Previous Questions", "Practice Set", "Mock Test",
        "Exam Guide", "Syllabus", "Preparation Book", "Study Material",
        "Nepal Government", "Civil Service", "Career Guidance",
        
        // Nepali Keywords
        "लोक सेवा", "लोक सेवा आयोग", "सरकारी नौकरी", "प्रतियोगितात्मक परीक्षा",
        "अधिकृत तह", "गजेटेड अधिकारी", "गैर-गजेटेड", "प्राविधिक सेवा",
        "प्रशासनिक सेवा", "मोडेल प्रश्न", "पुराना प्रश्नहरू", "अभ्यास सेट",
        "मोक टेस्ट", "परीक्षा गाइड", "पाठ्यक्रम", "तयारी पुस्तक",
        "अध्ययन सामग्री", "नेपाल सरकार", "नागरिक सेवा", "करियर मार्गदर्शन"
    ];
    
    // Merge and get unique keywords
    $allKeywords = array_merge($keywords, $loksewa_keywords);
    $uniqueKeywords = array_unique($allKeywords);
    
    // Return maximum 15 keywords
    return array_slice($uniqueKeywords, 0, 15);
}

function suggestTitles($author, $category) {
    // Base title suggestions for Lok Sewa preparation
    $titleSuggestions = [
        // English Titles
        "Complete $category Guide for Lok Sewa Exam",
        "$category: Master Key for Public Service Commission",
        "Lok Sewa $category Practice Manual with Model Questions",
        "Strategic Guide to $category for PSC Nepal",
        "$category Question Bank for Government Competitive Exams",
        "Comprehensive $category for Lok Sewa Aspirants",
        "$category Made Easy for PSC Examinations",
        "Expert $category Guide for Officer Level Exams",
        "$category Workbook with Previous Years Questions",
        "Lok Sewa $category: Complete Reference Book",
        
        // Nepali Titles
        "लोक सेवा $category: सम्पूर्ण गाइड र अभ्यास सेट",
        "$category लोक सेवा तयारी: मोडेल प्रश्नहरू सहित",
        "लोक सेवा आयोग $category: विशेष तयारी गाइड",
        "$category महारत: लोक सेवा परीक्षाका लागि",
        "लोक सेवा $category प्रैक्टिस बुक",
        "$category: लोक सेवा उम्मेदवारहरूको लागि",
        "लोक सेवा $category सजिलो भाषामा",
        "अधिकृत तह $category गाइड",
        "$category प्रश्नोत्तर: लोक सेवा परीक्षा",
        "लोक सेवा $category सम्पूर्ण सन्दर्भ"
    ];
    
    // Shuffle to get random suggestions each time
    shuffle($titleSuggestions);
    
    // Return 5 unique suggestions
    return array_slice($titleSuggestions, 0, 5);
}

function getTemplateInfo($conn) {
    $userId = getCurrentUserId();
    
    try {
        // Check if template_tracker table exists
        $checkTable = $conn->query("SHOW TABLES LIKE 'template_tracker'");
        if ($checkTable->num_rows === 0) {
            return [
                'current_template_number' => 1,
                'next_template_number' => 2,
                'total_uses' => 0,
                'last_used' => null,
                'recent_history' => [],
                'usage_distribution' => [],
                'total_templates' => 5,
                'note' => 'Template tracker table not created yet'
            ];
        }
        
        // Get current template info
        $stmt = $conn->prepare("SELECT current_template, total_uses, last_used FROM template_tracker WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $templateInfo = $result->fetch_assoc();
        } else {
            $templateInfo = ['current_template' => 1, 'total_uses' => 0, 'last_used' => null];
        }
        
        // Get recent history if table exists
        $checkHistoryTable = $conn->query("SHOW TABLES LIKE 'template_history'");
        $recentHistory = [];
        $usageDistribution = [];
        
        if ($checkHistoryTable->num_rows > 0) {
            // Get recent history
            $stmt = $conn->prepare("SELECT template_number, book_title, book_author, category, language, created_at FROM template_history WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $recentHistory = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
            // Get template usage distribution
            $stmt = $conn->prepare("SELECT template_number, COUNT(*) as usage_count FROM template_history WHERE user_id = ? GROUP BY template_number ORDER BY template_number");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $usageDistribution = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        
        $nextTemplate = ($templateInfo['current_template'] % 5) + 1;
        
        return [
            'current_template_number' => $templateInfo['current_template'],
            'next_template_number' => $nextTemplate,
            'total_uses' => $templateInfo['total_uses'],
            'last_used' => $templateInfo['last_used'],
            'recent_history' => $recentHistory,
            'usage_distribution' => $usageDistribution,
            'total_templates' => 5
        ];
    } catch (Exception $e) {
        // Fallback to session
        $currentTemplate = $_SESSION['template_counter_db'] ?? 1;
        $nextTemplate = ($currentTemplate % 5) + 1;
        
        return [
            'current_template_number' => $currentTemplate,
            'next_template_number' => $nextTemplate,
            'total_uses' => count($_SESSION['template_history_db'] ?? []),
            'last_used' => null,
            'recent_history' => array_slice($_SESSION['template_history_db'] ?? [], -10),
            'usage_distribution' => [],
            'total_templates' => 5,
            'note' => 'Using session fallback - database connection failed'
        ];
    }
}

function resetTemplateCounter($conn) {
    $userId = getCurrentUserId();
    
    try {
        // Check if table exists
        $checkTable = $conn->query("SHOW TABLES LIKE 'template_tracker'");
        if ($checkTable->num_rows === 0) {
            // Create table
            $conn->query("CREATE TABLE IF NOT EXISTS template_tracker (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL,
                current_template INT DEFAULT 1,
                total_uses INT DEFAULT 0,
                last_used TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_user (user_id)
            )");
        }
        
        $stmt = $conn->prepare("UPDATE template_tracker SET current_template = 1 WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        
        if ($conn->affected_rows === 0) {
            $stmt = $conn->prepare("INSERT INTO template_tracker (user_id, current_template, total_uses) VALUES (?, 1, 0)");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
        }
        
        // Clear session fallback
        unset($_SESSION['template_counter_db']);
        
        return [
            'success' => true,
            'message' => 'Template counter reset to Template 1',
            'new_template' => 1
        ];
    } catch (Exception $e) {
        $_SESSION['template_counter_db'] = 1;
        return [
            'success' => true,
            'message' => 'Template counter reset to Template 1 (session)',
            'new_template' => 1
        ];
    }
}

function setTemplateNumber($conn, $templateNumber) {
    if ($templateNumber < 1 || $templateNumber > 5) {
        return [
            'success' => false,
            'message' => 'Template number must be between 1 and 5'
        ];
    }
    
    $userId = getCurrentUserId();
    
    try {
        // Check if table exists
        $checkTable = $conn->query("SHOW TABLES LIKE 'template_tracker'");
        if ($checkTable->num_rows === 0) {
            // Create table
            $conn->query("CREATE TABLE IF NOT EXISTS template_tracker (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL,
                current_template INT DEFAULT 1,
                total_uses INT DEFAULT 0,
                last_used TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_user (user_id)
            )");
        }
        
        $stmt = $conn->prepare("UPDATE template_tracker SET current_template = ? WHERE user_id = ?");
        $stmt->bind_param("ii", $templateNumber, $userId);
        $stmt->execute();
        
        if ($conn->affected_rows === 0) {
            $stmt = $conn->prepare("INSERT INTO template_tracker (user_id, current_template, total_uses) VALUES (?, ?, 0)");
            $stmt->bind_param("ii", $userId, $templateNumber);
            $stmt->execute();
        }
        
        // Update session fallback
        $_SESSION['template_counter_db'] = $templateNumber;
        
        return [
            'success' => true,
            'message' => "Template set to $templateNumber",
            'template_set' => $templateNumber
        ];
    } catch (Exception $e) {
        $_SESSION['template_counter_db'] = $templateNumber;
        return [
            'success' => true,
            'message' => "Template set to $templateNumber (session)",
            'template_set' => $templateNumber
        ];
    }
}

function getTemplateUsageStats($conn) {
    $userId = getCurrentUserId();
    
    try {
        // Check if template_history table exists
        $checkTable = $conn->query("SHOW TABLES LIKE 'template_history'");
        if ($checkTable->num_rows === 0) {
            return [
                'overall' => ['total_books' => 0, 'note' => 'History table not created yet'],
                'daily_usage' => [],
                'top_categories' => []
            ];
        }
        
        // Overall statistics
        $stmt = $conn->prepare("
            SELECT 
                COUNT(*) as total_books,
                COUNT(DISTINCT category) as categories_used,
                MIN(created_at) as first_use,
                MAX(created_at) as last_use
            FROM template_history 
            WHERE user_id = ?
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $overallStats = $stmt->get_result()->fetch_assoc();
        
        // Daily usage
        $stmt = $conn->prepare("
            SELECT 
                DATE(created_at) as use_date,
                COUNT(*) as books_generated
            FROM template_history 
            WHERE user_id = ? 
            GROUP BY DATE(created_at) 
            ORDER BY use_date DESC 
            LIMIT 7
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $dailyStats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        
        // Most used categories
        $stmt = $conn->prepare("
            SELECT 
                category,
                COUNT(*) as usage_count
            FROM template_history 
            WHERE user_id = ? 
            AND category IS NOT NULL 
            AND category != ''
            GROUP BY category 
            ORDER BY usage_count DESC 
            LIMIT 5
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $categoryStats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        
        return [
            'overall' => $overallStats,
            'daily_usage' => $dailyStats,
            'top_categories' => $categoryStats
        ];
    } catch (Exception $e) {
        return [
            'overall' => ['total_books' => count($_SESSION['template_history_db'] ?? []), 'note' => 'Session data only'],
            'daily_usage' => [],
            'top_categories' => [],
            'error' => 'Database connection failed'
        ];
    }
}