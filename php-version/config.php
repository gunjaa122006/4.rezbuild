<?php
/**
 * Configuration File
 * Resume Keyword Analyzer - PHP Version
 */

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Gemini API Configuration
define('GEMINI_API_KEY', 'your_api_key_here');
define('GEMINI_API_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta/models/');

// Available Gemini Models (in order of preference)
define('GEMINI_MODELS', [
    'gemini-2.5-flash',
    'gemini-flash-latest',
    'gemini-2.5-pro',
    'gemini-pro-latest',
    'gemini-2.0-flash'
]);

// File Upload Settings
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_EXTENSIONS', ['txt', 'pdf', 'doc', 'docx', 'png', 'jpg', 'jpeg', 'gif', 'webp']);
define('UPLOAD_DIR', __DIR__ . '/uploads/');

// Application Settings
define('APP_NAME', 'Resume Keyword Analyzer');
define('APP_VERSION', '2.0-PHP');
define('SITE_URL', 'http://localhost');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('UTC');

// Helper function to check if API key is configured
function isApiKeyConfigured() {
    return !empty(GEMINI_API_KEY) && GEMINI_API_KEY !== 'YOUR_API_KEY_HERE';
}
