<?php
// admin/admin_lang.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = $_SESSION['admin_lang'] ?? 'np';

// Toggle language if requested
if (isset($_GET['lang'])) {
    $lang = $_GET['lang'] === 'en' ? 'en' : 'np';
    $_SESSION['admin_lang'] = $lang;
}

$text = [
    'np' => [
        'add_book' => 'पुस्तक थप्नुहोस्',
        'quick_add' => 'छिटो थप्नुहोस् (AI)',
        'manual_add' => 'म्यानुअल थप्नुहोस्',
        'upload_image' => 'पुस्तकको फोटो अपलोड गर्नुहोस्',
        'book_title' => 'पुस्तकको नाम',
        'author' => 'लेखक',
        'publisher' => 'प्रकाशक',
        'category' => 'वर्ग',
        'exam_prep' => 'परीक्षा तयारी',
        'post_name' => 'पदको नाम',
        'language' => 'भाषा',
        'price' => 'मूल्य',
        'stock' => 'मौज्दात',
        'description' => 'विवरण',
        'keywords' => 'खोज कुञ्जीशब्द',
        'generate_keywords' => 'कुञ्जीशब्द सिर्जना गर्नुहोस्',
        'generate_desc' => 'विवरण सिर्जना गर्नुहोस्',
        'save' => 'सेभ गर्नुहोस्',
        'cancel' => 'रद्ध गर्नुहोस्',
        'back_to_books' => 'पुस्तकहरूमा फर्कनुहोस्',
        'home' => 'गृहपृष्ठ',
        'books' => 'पुस्तकहरू',
        'book_info' => 'पुस्तक विवरण',
        'price_stock' => 'मूल्य र मौज्दात',
        'cover_image' => 'कभर फोटो',
        'analyzing_image' => 'तस्बिर विश्लेषण गरिदै...',
        'extracting_text' => 'टेकस्ट निकालिदै...',
        'generating_details' => 'विवरण तयार हुँदै...',
        'auto_filled' => 'स्वत: भरियो!',
        'fill_error' => 'विवरण भर्न असफल। कृपया म्यानुअल भर्नुहोस्।',
        'ocr_helper' => 'पुस्तकको कभर फोटो अपलोड गर्नुहोस्, AI ले विवरण भर्नेछ।',
    ],
    'en' => [
        'add_book' => 'Add Book',
        'quick_add' => 'Quick Add (AI)',
        'manual_add' => 'Manual Add',
        'upload_image' => 'Upload Book Image',
        'book_title' => 'Book Title',
        'author' => 'Author',
        'publisher' => 'Publisher',
        'category' => 'Category',
        'exam_prep' => 'Exam Preparation',
        'post_name' => 'Post Name',
        'language' => 'Language',
        'price' => 'Price',
        'stock' => 'Stock',
        'description' => 'Description',
        'keywords' => 'Search Keywords',
        'generate_keywords' => 'Generate Keywords',
        'generate_desc' => 'Generate Description',
        'save' => 'Save',
        'cancel' => 'Cancel',
        'back_to_books' => 'Back to Books',
        'home' => 'Home',
        'books' => 'Books',
        'book_info' => 'Book Information',
        'price_stock' => 'Price & Stock',
        'cover_image' => 'Cover Image',
        'analyzing_image' => 'Analyzing image...',
        'extracting_text' => 'Extracting text...',
        'generating_details' => 'Generating details...',
        'auto_filled' => 'Auto filled!',
        'fill_error' => 'Failed to fill details. Please fill manually.',
        'ocr_helper' => 'Upload book cover image, AI will fill the details.',
    ]
];
