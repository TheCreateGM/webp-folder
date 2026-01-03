<?php
// Simple Laravel bootstrap for minimal setup
require_once __DIR__ . '/vendor/autoload.php';

// Start session for cart functionality
session_start();

// Simple routing helper
function route($name, $params = []) {
    $routes = [
        'products' => '/',
        'cart' => '/cart',
        'cart.add' => '/cart/add',
        'cart.update' => '/cart/update',
        'cart.remove' => '/cart/remove'
    ];
    
    return $routes[$name] ?? '/';
}

// View helper
function view($template, $data = []) {
    extract($data);
    $file = __DIR__ . "/resources/views/{$template}.php";
    if (file_exists($file)) {
        include $file;
    }
}

// Redirect helper
function redirect($url) {
    header("Location: {$url}");
    exit();
}