<?php

require 'controllers/AuthController.php';
require 'controllers/HomeController.php';
require 'controllers/BookController.php';

$server = $_SERVER["REQUEST_URI"];
$method = $_SERVER["REQUEST_METHOD"];

// ==================== ROUTES ====================

if ($server == "/") {
    return HomeController::index();
}

if ($server == "/dashboard") {
    return HomeController::home();
}

if ($server == "/book") {
    return BookController::index();
}

if ($server == "/admin-book") {
    return BookController::adminIndex();
}

// === CREATE ===
if ($server == "/create-book" && $method == "GET") {
    return BookController::create();
}
if ($server == "/store-book" && $method == "POST") {
    return BookController::store();
}

// === EDIT (GET) dan UPDATE (POST) ===
if (preg_match("#^/edit-book/(\d+)$#", $server, $matches) && $method == "GET") {
    $_GET["id"] = $matches[1];
    return BookController::edit();
}

if (preg_match("#^/update-book/(\d+)$#", $server, $matches) && $method == "POST") {
    $_POST["id"] = $matches[1];
    return BookController::update();
}

// === DELETE ===
if (preg_match("#^/delete-book/(\d+)$#", $server, $matches)) {
    $_GET["id"] = $matches[1];
    return BookController::delete();
}

// === MEMBER / AUTH ===
if ($server == "/create-member") {
    if ($method == "GET") return AuthController::register();
    return AuthController::store();
}

if ($server == "/auth") {
    if ($method == "GET") return AuthController::index();
    return AuthController::auth();
}

if ($server == "/logout") {
    return AuthController::destroy();
}

// === 404 ===
return require "views/notFoundPage.php";
