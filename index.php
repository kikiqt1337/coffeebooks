<?php 
session_start();
require_once 'components/header.php';
require_once 'db/config.php';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Библиотека кофейни «Кофе&Книги»</title>
</head>
<body>
    

<div class="main">
    <div class="form_container">
        <div class="add__book">
            <div class="form_title">Добавить книгу</div>
            <form action="db/books/add_book.php" method="post">
                <div class="add__form-item">
                    <input type="text" class="form__input"  name="name__book" required placeholder="Название книги">
                 </div>                
                <div class="add__form-item">
                    <input type="text" class="form__input"  name="author__book" required placeholder="Автор книги">
                </div>                
                <div class="add__form-item">
                    <input type="number" class="form__input"   name="year__book" required maxlength="4" placeholder="Год издания">
                    
                </div>
                <div class="new_btn_container">
                    <button class="new_btn" type="submit">Добавить</button>
                </div>      
                <small><?= isset($_SESSION['errors']['name']) ? $_SESSION['errors']['name'] : '' ?></small>
                <small><?= isset($_SESSION['errors']['year']) ? $_SESSION['errors']['year'] : '' ?></small>          
            </form>
        </div>
    </div>
    <div class="catalog_books">
        <div class="catalog_title">Каталог книг</div>
        <?php 
            if (isset($_SESSION['message']) && $_SESSION['message'] != '') {
                print($_SESSION['message']);
            };
            if (isset($_SESSION['error']) && $_SESSION['error'] != '') {
                print($_SESSION['error']);
            };
            if (isset($_SESSION['return']) && $_SESSION['return'] != '') {
                print($_SESSION['return']);
            };
            if (isset($_SESSION['return_error']) && $_SESSION['return_error'] != '') {
                print($_SESSION['return_error']);
            };
            if (isset($_SESSION['date_error']) && $_SESSION['date_error'] != '') {
                print($_SESSION['date_error']);
            };
            if (isset($_SESSION['issue']) && $_SESSION['issue'] != '') {
                print($_SESSION['issue']);
            };
            if (isset($_SESSION['date_incorrect']) && $_SESSION['date_incorrect'] != '') {
                print($_SESSION['date_incorrect']);
            };
        ?>
        <?php require_once 'db/books/index.php'?>
        <?php 
            foreach ($books as $book) {
                $today = new DateTime();
                $overdue = false;
            if(isset($book['return_date']) && !empty($book['return_date'] && $book['status'] == 'issued')){
                $return_date = new DateTime($book['return_date']);
                if ($return_date < $today) {
                    $overdue = true;
                };
            };?>
            <div class="book__item">
                <div class="book__item-name"><?= $book['title'] ?></div>
                <div class="book__item-author"><?= $book['author']?></div>
                <div class="book__item-year"><?= $book['year'] ?></div>
                <div class="book__item-status">
                    <?php if (isset($overdue) && $overdue == true) { ?>
                        <div class="overdue_book">Просрочена</div>
                        <?php } elseif($book['status'] == 'available') { ?>
                            <div class="available_book">В наличии</div>
                        <?php } elseif($book['status'] == 'issued') { ?>
                            <div class="issued_book">Выдана</div>
                    <?php } ?>
                </div>
                <div class="book__item-fuction">
                    <?php if ($book['status'] == 'available') { ?>
                       <a href="issue.php" class="issue_link-a">
                        <form action="issue.php" method="post">
                            <input type="hidden" name="book_id" value="<?= htmlspecialchars($book['id']) ?>">
                            <input type="hidden" name="book_name" value="<?= htmlspecialchars($book['title']) ?>">
                            <button type="submit" class="issue_link">Выдать</button>
                        </form>
                    </a>
                    <?php } elseif($book['status'] == 'issued'){?>
                        <form action="db/books/return.php" method="post">
                            <input type="hidden" name="book_id" value="<?= htmlspecialchars($book['id']) ?>">
                            <button type="submit" class="return-btn">Вернуть</button>
                        </form>
                    <?php }?>
                    <form action="db/books/delete.php" method="post">
                        <input type="hidden" name="book_id" value="<?= htmlspecialchars($book['id']) ?>">
                        <button type="submit" class="delete-btn">Удалить</button>
                    </form>
                </div>
            </div>
         <?php   }?>
    </div>
</div>
</body>
</html>