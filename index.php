<?php

/**
 * Hostinger Root Fallback Entry Point
 * Ensures requests to "/" never return 403 Forbidden when document root is public_html.
 */
chdir(__DIR__ . '/public');
require __DIR__ . '/public/index.php';
