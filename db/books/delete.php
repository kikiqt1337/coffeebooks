<?php

require_once __DIR__.'/../config.php';

if ($_SERVER['REQUEST_METHOD']=== 'POST') {
    if (isset($_POST['book_id'])) {
        $id = (int)$_POST['book_id'];
        try{
        $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$id]);
        session_start();
        $_SESSION['message'] = "Книга успешно удалена";
        header("Location: ../../index.php");
        exit;
        }catch(PDOException $ex){
            session_start();
            $_SESSION['error'] = "Ошибка при удалении книги: " . $ex->getMessage();
            header("Location: ../../index.php");
            exit;
        }
    }
    

}