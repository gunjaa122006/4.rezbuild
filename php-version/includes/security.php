<?php
/**
 * .htaccess equivalent configuration
 * Copy this to your web server configuration or use it as .htaccess
 */

// Security Headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Content Security Policy (adjust as needed)
header("Content-Security-Policy: default-src 'self' 'unsafe-inline' https://generativelanguage.googleapis.com;");

// Hide PHP version
header_remove('X-Powered-By');
