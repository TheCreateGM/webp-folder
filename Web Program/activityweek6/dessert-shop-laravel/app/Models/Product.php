<?php

namespace App\Models;

class Product
{
    // Dessert data
    protected static $desserts = [
        "Chocolate Cake" => 10,
        "Ice Cream" => 5,
        "Cheesecake" => 12,
        "Brownie" => 8,
        "Donut" => 3
    ];

    public static function all()
    {
        return collect(self::$desserts)->map(function ($price, $name) {
            return (object) [
                'name' => $name,
                'price' => $price
            ];
        });
    }

    public static function find($name)
    {
        if (isset(self::$desserts[$name])) {
            return (object) [
                'name' => $name,
                'price' => self::$desserts[$name]
            ];
        }
        return null;
    }

    public static function getPrice($name)
    {
        return self::$desserts[$name] ?? 0;
    }
}