<!DOCTYPE HTML>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Books - Ainhoa</title>
    <link rel="stylesheet" href="../css/books.css">
</head>
<body>
<h3>Create a BOOKS CRUD with PHP OOP and MVC (Ainhoa)</h3>
<div>
    <a href="index.php?op=new">Add new book</a>
    <a href="books_pdf.php">Generate a PDF</a>
</div>
<br>
<table>
    <thead>
    <tr>
        <th><a href="?orderby=isbn">ISBN</a></th>
        <th><a href="?orderby=title">Title</a></th>
        <th><a href="?orderby=author">Author</a></th>
        <th><a href="?orderby=publisher">Publisher</a></th>
        <th><a href="?orderby=pages">Pages</a></th>
        <th>&nbsp</th>
        <th>&nbsp</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($books as $book) : ?>
        <tr>
            <td>
                <a href="index.php?op=show&id=<?php echo $book->id; ?>"><?php echo htmlentities($book->isbn); ?></a>
            </td>
            <td><?php echo htmlentities($book->title); ?></td>
            <td><?php echo htmlentities($book->author); ?></td>
            <td><?php echo htmlentities($book->publisher); ?></td>
            <td><?php echo htmlentities($book->pages); ?></td>
            <td><a href="index.php?op=edit&id=<?php echo $book->id; ?>">edit</a></td>
            <td><a href="index.php?op=delete&id=<?php echo $book->id; ?>"
                   onclick="return confirm('Are you sure you want to delete?');">delete</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div>
    <?php if ($page > 1){ ?>
        <a href="?page=<?php echo $page - 1; ?>&orderby=<?php echo $orderby; ?>">Anterior</a>
    <?php }; ?>

    <span> Página <?php echo $page; ?> de <?php echo $totalPages; ?> </span>

    <?php if ($page < $totalPages){ ?>
        <a href="?page=<?php echo $page + 1; ?>&orderby=<?php echo $orderby; ?>">Siguiente</a>
    <?php } ?>
</div>
</body>
</html>