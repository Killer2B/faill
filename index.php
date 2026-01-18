<?php
/**
 * Main Entry Point
 * Single entry point with routing
 * 
 * Web Development Portfolio Platform
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path
define('BASE_PATH', __DIR__);

// Load configuration
require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . '/core/Router.php';
require_once BASE_PATH . '/core/helpers.php';

// Start session
session_start();

// Initialize router
$router = new Router();

// Get requested URL
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

// Route the request
$router->route($url);
