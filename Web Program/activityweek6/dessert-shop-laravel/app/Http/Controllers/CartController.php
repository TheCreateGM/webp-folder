<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CartController
{
    public function index()
    {
        $message = '';
        
        // Update quantities
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_cart'])) {
            foreach ($_POST['quantities'] as $product => $quantity) {
                if ($quantity > 0) {
                    $_SESSION['cart'][$product] = $quantity;
                } else {
                    // Remove if qty = 0
                    unset($_SESSION['cart'][$product]);
                }
            }
            $message = 'Cart updated successfully!';
        }
        
        // Remove items
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['remove_item'])) {
            $product_to_remove = $_POST['remove_item'];
            unset($_SESSION['cart'][$product_to_remove]);
            $message = "$product_to_remove removed from cart!";
        }
        
        $cart = $_SESSION['cart'] ?? [];
        $total = $this->calculateTotal($cart);
        
        return view('cart.index', compact('cart', 'total', 'message'));
    }
    
    private function calculateTotal($cart)
    {
        $total = 0;
        foreach ($cart as $product => $quantity) {
            $price = Product::getPrice($product);
            $total += $price * $quantity;
        }
        return $total;
    }
}