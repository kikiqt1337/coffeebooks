<?php 
require_once 'components/header.php';
require_once 'db/config.php';

if ($_SERVER['REQUEST_METHOD']=== 'POST') {
    if (isset($_POST['book_id'])) {
        $id  = (int)$_POST['book_id'];
        $title = $_POST['book_name'];  
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Выдать книгу</title>
</head>
<body>
<div class="main">
    <div class="form_block">
         <div class="form_title">Выдать книгу</div>
         <form action="db/books/issue.php" method="post">
            <input type="hidden" required name="book_id" value="<?= htmlspecialchars($id) ?>">
            <div class="form-item"><input type="text" class="form__input" name="book_name" required value="<?= htmlspecialchars($title)  ?>"></div>
            <div class="form-item"><input type="text" name="reader" class="form__input" required placeholder="Кому"></div>
           <div class="form-item"> <input type="date" name="return_date" class="form__input" required placeholder="Дата возврата"></div>
           <button class="issue-btn">Выдать</button>
         </form>
         
         
    </div>
</div>