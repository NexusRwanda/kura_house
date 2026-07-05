<?php
/**
 * Language System
 */

// Default language
$lang = $_SESSION['lang'] ?? 'en';

// Language files
$lang_files = [
    'en' => 'English',
    'rw' => 'Kinyarwanda'
];

// Load language file
$lang_file = __DIR__ . "/../lang/{$lang}.php";
if (file_exists($lang_file)) {
    $translations = require $lang_file;
} else {
    $translations = require __DIR__ . "/../lang/en.php";
}

/**
 * Get translation
 */
function t($key) {
    global $translations;
    return $translations[$key] ?? $key;
}

/**
 * Set language
 */
function setLanguage($lang) {
    $available = ['en', 'rw'];
    if (in_array($lang, $available)) {
        $_SESSION['lang'] = $lang;
    }
}
