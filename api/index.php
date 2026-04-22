<?php

// Suppress deprecation warnings from PHP 8.5+ (standard for Vercel production)
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', '0');

// Forward Vercel requests to the Laravel public index
require __DIR__ . '/../public/index.php';
