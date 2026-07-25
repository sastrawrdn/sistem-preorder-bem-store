<?php

return [

    "/" => [
        "controller" => "HomeController",
        "method" => "index"
    ],

    "/login" => [
        "controller" => "AuthController",
        "method" => "login"
    ],

    "/register" => [
        "controller" => "AuthController",
        "method" => "register"
    ],

    "/logout" => [
        "controller" => "AuthController",
        "method" => "logout"
    ],

    "/dashboard" => [
        "controller" => "DashboardController",
        "method" => "index"
    ],

    /*
    |--------------------------------------------------------------------------
    | ADMIN PRODUK
    |--------------------------------------------------------------------------
    */

    "/admin/products" => [
        "controller" => "AdminProductController",
        "method" => "index"
    ],

    "/admin/products/create" => [
        "controller" => "AdminProductController",
        "method" => "create"
    ],

    "/admin/products/store" => [
        "controller" => "AdminProductController",
        "method" => "store"
    ],

    "/admin/products/edit" => [
        "controller" => "AdminProductController",
        "method" => "edit"
    ],

    "/admin/products/update" => [
        "controller" => "AdminProductController",
        "method" => "update"
    ],

    "/admin/products/delete" => [
        "controller" => "AdminProductController",
        "method" => "delete"
    ],

    /*
    |--------------------------------------------------------------------------
    | ADMIN KATEGORI
    |--------------------------------------------------------------------------
    */

    "/admin/categories" => [
        "controller" => "AdminCategoryController",
        "method" => "index"
    ],

    "/admin/categories/create" => [
        "controller" => "AdminCategoryController",
        "method" => "create"
    ],

    "/admin/categories/store" => [
        "controller" => "AdminCategoryController",
        "method" => "store"
    ],

    "/admin/categories/edit" => [
        "controller" => "AdminCategoryController",
        "method" => "edit"
    ],

    "/admin/categories/update" => [
        "controller" => "AdminCategoryController",
        "method" => "update"
    ],

    "/admin/categories/delete" => [
        "controller" => "AdminCategoryController",
        "method" => "delete"
    ],

    /*
    |--------------------------------------------------------------------------
    | PRODUK
    |--------------------------------------------------------------------------
    */

    "/products" => [
        "controller" => "ProductController",
        "method" => "index"
    ],

    "/product" => [
    "controller" => "ProductController",
    "method" => "show"
    ],

    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    "/cart" => [
        "controller" => "CartController",
        "method" => "index"
    ],

    "/cart/add" => [
        "controller" => "CartController",
        "method" => "add"
    ],

    "/cart/increase" => [
        "controller" => "CartController",
        "method" => "increase"
    ],

    "/cart/decrease" => [
        "controller" => "CartController",
        "method" => "decrease"
    ],

    "/cart/remove" => [
        "controller" => "CartController",
        "method" => "remove"
    ],

    "/cart/clear" => [
        "controller" => "CartController",
        "method" => "clear"
    ],

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */

    "/checkout" => [
        "controller" => "CartController",
        "method" => "checkout"
    ],

    "/checkout/store" => [
        "controller" => "CartController",
        "method" => "store"
    ],

    /*
    |--------------------------------------------------------------------------
    | ORDER
    |--------------------------------------------------------------------------
    */

    "/orders" => [
        "controller" => "OrderController",
        "method" => "index"
    ],

    "/orders/detail" => [
        "controller" => "OrderController",
        "method" => "detail"
    ],

    "/orders/edit" => [
        "controller" => "OrderController",
        "method" => "edit"
    ],

    "/orders/update" => [
        "controller" => "OrderController",
        "method" => "update"
    ],

    "/orders/report" => [
        "controller" => "OrderController",
        "method" => "report"
    ],

    "/orders/excel" => [
    "controller" => "OrderController",
    "method" => "excel"
],

    /*
    |--------------------------------------------------------------------------
    | PAYMENT
    |--------------------------------------------------------------------------
    */

    "/payment" => [
        "controller" => "OrderController",
        "method" => "payment"
    ],

    "/payment/upload" => [
        "controller" => "OrderController",
        "method" => "uploadPayment"
    ],

    "/payment" => [
    "controller" => "OrderController",
    "method" => "payment"
],

"/payment/upload" => [
    "controller" => "OrderController",
    "method" => "uploadPayment"
],

"/payment/verify" => [
    "controller" => "OrderController",
    "method" => "verifyPayment"
],

"/payment/reject" => [
    "controller" => "OrderController",
    "method" => "rejectPayment"
],

"/profile" => [
    "controller" => "ProfileController",
    "method" => "index"
],

"/profile/update" => [
    "controller" => "ProfileController",
    "method" => "update"
],

];