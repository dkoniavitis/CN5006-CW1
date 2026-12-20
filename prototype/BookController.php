<?php
require_once 'Book.php';

class BookController extends Book {
    public function getBooksList() {
        return $this->getAllBooks();
    }

public function createBook ($title, $author, $category, $isbn, $copies) {
    if (empty ($title) || empty($author) || empty ($category) || empty ($isbn) || empty ($copies)) {
        return "Παρακαλώ συμπληρώστε όλα τα πεδία του βιβλίου.";
    }

    if (!isnumeric($copies) || $copies < 1 ) {
        return "Ο αριθμός αντιτύπων πρέπει να είναι θετικός ακέραιος αριθμός,";
    }

    if ($this->setBook($titlte, $author, $category, $isbn, (int)$copies)) {
        return "success";
    } 
    else {
        return "Παρουσιάστηκε σφάλμα (πιθανόν το ISBN υπάρχει ήδη).";
    }
}
}

if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset ($_POST['add_book'])) {
    session_start();

    if (!isset($_SESSION['role_id']) || $_SESSION ['role_id'] !=2) {
        die("Forbidden Action");
    }

    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $copies = $_POST['copies'] ?? 1;

    $controller = new BookController();
    $result  = $controlller->createBook($title, $author, $category, $isbn, $copies);

    if($result === "success") {
        header("Location: AdminMainPage.php?book=added");
        exit();
    }
    else {
        header("Location: AdminMainPage.php?error=" .urlencode($result));
        exit();
    }
}

