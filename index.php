<?php
// http://www.w3programmers.com/crud-with-php-oop-and-mvc-design-pattern/
// https://github.com/keefekwan/php_crud_mvc_oop

require_once 'controller/BooksController.php';

$controller = new BooksController();

$controller->handleRequest();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info book</title>
    <link rel="stylesheet" href="../css/books.css">
</head>
<body>
    
</body>
</html>