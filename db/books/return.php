<?php 

require_once __DIR__.'/../config.php';

if ($_SERVER['REQUEST_METHOD']=== 'POST') {
    if (isset($_POST['book_id'])) {
        $id = (int)$_POST['book_id'];
        try {
            $stmt = $pdo -> prepare('UPDATE books SET status = "available" , reader_name = NULL , issue_date = NULL , return_date = NULL  WHERE id = ?' );
            $stmt->execute([$id]);
            session_start();
            $_SESSION['return'] = 'Книга успешно возвращена';
            header('Location: ../../index.php');
            exit;
        } catch (PDOException $ex) {
           session_start();
            $_SESSION['return_error'] = 'Ошибка при возврате книги'.$ex->getMessage();
            header('Location: ../../index.php');
            exit;
        }
    }
}