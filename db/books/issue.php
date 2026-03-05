<?php

require_once __DIR__.'/../config.php';

if ($_SERVER['REQUEST_METHOD']=== 'POST') {
    if (isset($_POST['book_id'])) {
        $id = (int)$_POST['book_id'];
        $title =htmlspecialchars($_POST['book_name']);
        $reader =htmlspecialchars($_POST['reader']);
        
        $return =$_POST['return_date'];

        $issue_date = new DateTime('today');
        $return_date = new DateTime($return);


        if ($return_date < $issue_date) {
            session_start();
            $_SESSION['date_incorrect'] = 'Дата выдачи и возврата указаны неверно';
            header("Location: ../../index.php");
            exit;
        }
        if ( empty($return)) {
            session_start();
            $_SESSION['date_error'] = 'Дата выдачи или возврата не указаны';
            header("Location: ../../index.php");
            exit;
        }
        try{
        $stmt = $pdo->prepare('UPDATE books SET status = "issued" , reader_name = ? , issue_date = ? , return_date = ? WHERE id = ?');
        $stmt->execute([$reader , $issue , $return , $id]);
        session_start();
        $_SESSION['issue'] = "Книга успешно выдана";
        
        header("Location: ../../index.php");
        exit;
        }catch(PDOException $ex){
            session_start();
            $_SESSION['issue_error'] = "Ошибка при выдаче книги: " . $ex->getMessage();
            header("Location: ../../index.php");
            exit;
        }
    }
    

}