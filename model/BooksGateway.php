<?php
require_once 'Database.php';

class BooksGateway extends Database
{

    public function selectAll($order)
    {
        if (!isset($order)) {
            $order = 'title';
        }
        $pdo = Database::connect();
        $sql = $pdo->prepare("SELECT * FROM books ORDER BY $order LIMIT ? OFFSET ?");
        $sql->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $sql->bindValue(2, (int)$offset, PDO::PARAM_INT);
        $sql->execute();
        // $result = $sql->fetchAll(PDO::FETCH_ASSOC);

        $books = array();
        while ($obj = $sql->fetch(PDO::FETCH_OBJ)) {

            $books[] = $obj;
        }
        return $books;
    }

    //funcion apra contar los libros
    public function countBooks()
    {
        $pdo = Database::connect();
        $sql = $pdo->query("SELECT COUNT(*) FROM books");
        $result = $sql->fetchColumn();
        return $result;
    }


    public function selectById($id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("SELECT * FROM books WHERE id = ?");
        $sql->bindValue(1, $id);
        $sql->execute();
        $result = $sql->fetch(PDO::FETCH_OBJ);

        return $result;
    }

    public function insert($isbn, $title, $author, $publisher, $pages)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("INSERT INTO books (isbn, title, author, publisher, pages) VALUES (?, ?, ?, ?, ?)");
        $result = $sql->execute(array($isbn, $title, $author, $publisher, $pages));
    }

    public function edit($isbn, $title, $author, $publisher, $pages, $id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("UPDATE books set isbn = ?, title = ?, author = ?, publisher = ?, pages = ? WHERE id = ? LIMIT 1");
        $result = $sql->execute(array($isbn, $title, $author, $publisher, $pages, $id));
    }

    public function delete($id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $sql->execute(array($id));
    }

    //funcion para paginar
    public function selectPage($order, $limit, $offset)
    {
        if (!$order) {
            $order = 'title';
        }

        $pdo = Database::connect();
        $sql = $pdo->prepare("SELECT * FROM books ORDER BY $order LIMIT ? OFFSET ?");
        $sql->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $sql->bindValue(2, (int)$offset, PDO::PARAM_INT);
        $sql->execute();

        $result = $sql->fetchAll(PDO::FETCH_OBJ);
        return $result;
    }
    
}

?>