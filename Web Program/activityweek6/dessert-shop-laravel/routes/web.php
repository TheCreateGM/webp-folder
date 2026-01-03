<?php

// Simple router for dessert shop
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {
    case '/':
    case '/products':
        $controller = new \App\Http\Controllers\ProductController();
        $controller->index();
        break;
        
    case '/cart':
        $controller = new \App\Http\Controllers\CartController();
        $controller->index();
        break;
        
    default:
        header("HTTP/1.0 404 Not Found");
        echo "<h1>404 - Page Not Found</h1>";
        break;
}