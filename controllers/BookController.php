<?php

require_once "Controllers.php";
require_once "models/Category.php";

class BookController extends Controllers
{
    static function index()
    {
        session_start();
        $dataLogin = $_SESSION["is_login"] ?? false;
        $data = new Category();
        return self::view("views/book.php", $data->getData(), $dataLogin);
    }

    static function create()
    {
        $category = new Category();
        require_once "models/Book.php";
        $bookModel = new Book();

        $data = [
            'categories' => $category->getData(),
            'books' => $bookModel->getAll()
        ];

        return self::view("views/admin/create_book.php", $data);
    }

    static function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return header('Location: /create-book');

        $category_id = $_POST['category_id'] ?? null;
        $title = $_POST['title'] ?? null;
        $author = $_POST['author'] ?? null;
        $year = $_POST['year'] ?? null;
        $qty = $_POST['qty'] ?? null;

        require_once "models/Book.php";
        $book = new Book();
        $book->create($category_id, $title, $author, $year, $qty);

        return header('Location: /create-book');
    }

    static function delete($id)
    {
        require_once "models/Book.php";
        $book = new Book();
        $book->delete($id);

        return header('Location: /create-book');
    }

    static function show($id)
    {
        $data = new Category();
        return self::view("views/admin/update_book.php", $data->getData());
    }
}
