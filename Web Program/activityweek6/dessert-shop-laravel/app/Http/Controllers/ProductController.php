<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController
{
    public function index()
    {
        $products = Product::all();
        $message = '';
        
        // Handle cart submission
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product'])) {
            $product = $_POST['product'];
            $quantity = (int)$_POST['quantity'];
            
            // Init cart
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            // Add to cart
            if (!isset($_SESSION['cart'][$product])) {
                $_SESSION['cart'][$product] = $quantity; // first add
            } else {
                $_SESSION['cart'][$product] += $quantity; // add qty
            }
            
            $message = "$quantity x $product added to cart!";
        }
        
        return view('products.index', compact('products', 'message'));
    }
}