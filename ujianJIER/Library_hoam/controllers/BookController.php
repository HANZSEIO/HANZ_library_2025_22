<?php
require_once "models/Book.php";
require_once "models/Category.php";

class BookController
{
    // ==================== PUBLIC (untuk semua user) ====================
    public static function index()
    {
        session_start();
        $bookModel = new Book();
        $categoryModel = new Category();

        $books = $bookModel->getAll();
        $data = $categoryModel->getAll();

        $isLogin = isset($_SESSION["id"]);
        require_once "views/book.php";
    }

    // ==================== ADMIN ONLY ====================
    public static function adminIndex()
    {
        self::authorizeAdmin();
        $bookModel = new Book();
        $books = $bookModel->getAll();
        require_once "views/admin/book_HU.php";
    }

    public static function create()
    {
        self::authorizeAdmin();
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        require_once "views/admin/create_book.php";
    }

    public static function store()
    {
        self::authorizeAdmin();

        $title = $_POST["title"];
        $author = $_POST["author"];
        $year = $_POST["year"];
        $stock = $_POST["stock"];
        $category_id = $_POST["category_id"];

        $bookModel = new Book();
        $bookModel->store($title, $author, $year, $stock, $category_id);

        header("Location: /admin-book");
        exit;
    }

    public static function edit()
    {
        self::authorizeAdmin();
        $id = $_GET["id"] ?? null;
        if (!$id) {
            header("Location: /admin-book");
            exit;
        }

        $bookModel = new Book();
        $categoryModel = new Category();
        $book = $bookModel->find($id);
        $data = $categoryModel->getAll();

        require_once "views/admin/update_book.php";
    }

    public static function update()
    {
        self::authorizeAdmin();
        $id = $_POST["id"];
        $title = $_POST["title"];
        $author = $_POST["author"];
        $year = $_POST["year"];
        $stock = $_POST["stock"];
        $category_id = $_POST["category_id"];

        $bookModel = new Book();
        $bookModel->updateBook($id, $title, $author, $year, $stock, $category_id);

        header("Location: /admin-book");
        exit;
    }

    public static function delete()
    {
        self::authorizeAdmin();
        $id = $_GET["id"] ?? null;
        if ($id) {
            $bookModel = new Book();
            $bookModel->deleteBook($id);
        }
        header("Location: /admin-book");
        exit;
    }

    // ==================== HAK AKSES ADMIN ====================
    private static function authorizeAdmin()
    {
        session_start();
        if (!isset($_SESSION["role"]) || strtolower($_SESSION["role"]) !== "admin") {
            header("Location: /auth");
            exit();
        }
    }
}
