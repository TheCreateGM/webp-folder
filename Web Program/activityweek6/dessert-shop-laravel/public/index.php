<?php
// Laravel-style entry point
require_once __DIR__ . '/../bootstrap.php';

// Load classes
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace(['\\', 'App/'], ['/', 'app/'], $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Simple collect helper for Product model
if (!function_exists('collect')) {
    function collect($items) {
        return new class($items) {
            private $items;
            
            public function __construct($items) {
                $this->items = $items;
            }
            
            public function map($callback) {
                $result = [];
                foreach ($this->items as $key => $value) {
                    $result[] = $callback($value, $key);
                }
                return $result;
            }
        };
    }
}

// Route the request
require_once __DIR__ . '/../routes/web.php';