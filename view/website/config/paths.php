<?php
/**
 * Path Configuration for Website
 * 
 * Auto-detects environment:
 * - Localhost: '/quizyall/'
 * - Production (quizyall.com): '/'
 */

// Auto-detect environment based on domain
$host = $_SERVER['HTTP_HOST'] ?? '';
$is_production = (strpos($host, 'quizyall.com') !== false || strpos($host, 'www.quizyall.com') !== false);

// Base path for assets and links
// Use root path for production, subdirectory for localhost
$BASE_PATH = $is_production ? '/' : '/quizyall/';

// Asset paths
$ASSETS_PATH = $BASE_PATH . 'assets/';
$CSS_PATH = $ASSETS_PATH . 'css/';
$JS_PATH = $ASSETS_PATH . 'js/';
$IMAGES_PATH = $ASSETS_PATH . 'website/image/';

// Helper function to get asset URL
function asset_url($path) {
    global $ASSETS_PATH;
    return $ASSETS_PATH . ltrim($path, '/');
}

// Helper function to get image URL
function image_url($filename) {
    global $IMAGES_PATH;
    return $IMAGES_PATH . ltrim($filename, '/');
}

// Helper function to get CSS URL
function css_url($filename) {
    global $CSS_PATH;
    return $CSS_PATH . ltrim($filename, '/');
}

// Helper function to get JS URL
function js_url($filename) {
    global $JS_PATH;
    return $JS_PATH . ltrim($filename, '/');
}

