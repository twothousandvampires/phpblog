<?php

$path = parse_url($_SERVER['REQUEST_URI'])['path'];

$roures = [
    '/' => 'pages/main.php',
    '/category' => 'pages/category.php',
    '/article' => 'pages/article.php',
    '/another_page' => 'pages/another_page.php'
];

goToPage($roures, $path);

function goToPage($routes, $path) {
  
    if(array_key_exists($path, $routes)){
        require $routes[$path];
    }
    else{
        require 'pages/404.php';
    }
}